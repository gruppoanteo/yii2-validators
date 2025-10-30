<?php

namespace anteo\validators;

use Yii;
use yii\validators\Validator;

/**
 * IbanValidator validates that the attribute value is a well formed IBAN.
 * 
 * @author Pietro Bardone <pietro.bardone@gruppoanteo.it>
 * @since 2.0
 */
class IbanValidator extends Validator
{
    /**
     * @var string user-defined error message used when the value is not well formed for the given country.
     */
    public $notWellFormed;
    /**
     * @var string user-defined error message used when the information about country found in the value is wrong.
     */
    public $wrongCountry;
    /**
     * @var string user-defined error message used when the control char value is wrong.
     */
    public $errorControlChar;
    /**
	 * IBAN patterns for each country
	 * 
	 * @var array
	 */
	private $_patterns = [
		'AD' => '/^AD[0-9]{2}[0-9]{8}[A-Z0-9]{12}$/',				// Andorra
		'AT' => '/^AT[0-9]{2}[0-9]{5}[0-9]{11}$/',					// Austria
		'BA' => '/^BA[0-9]{2}[0-9]{6}[0-9]{10}$/',					// Bosnia and Herzegovina
		'BE' => '/^BE[0-9]{2}[0-9]{3}[0-9]{9}$/',					// Belgium
		'BG' => '/^BG[0-9]{2}[A-Z]{4}[0-9]{4}[0-9]{2}[A-Z0-9]{8}$/', // Bulgaria
		'CH' => '/^CH[0-9]{2}[0-9]{5}[A-Z0-9]{12}$/',				// Switzerland
		//  CS to Serbia and Montenegro until the split into rs (Serbia) and me (Montenegro)
		'CS' => '/^CS[0-9]{2}[0-9]{3}[0-9]{15}$/', 					// Serbia and Montenegro
		'CY' => '/^CY[0-9]{2}[0-9]{8}[A-Z0-9]{16}$/',				// Cyrus
		'CZ' => '/^CZ[0-9]{2}[0-9]{4}[0-9]{16}$/',					// Czech Republic
		'DE' => '/^DE[0-9]{2}[0-9]{8}[0-9]{10}$/',					// Germany
		'DK' => '/^DK[0-9]{2}[0-9]{4}[0-9]{10}$/',					// Denmark
		'EE' => '/^EE[0-9]{2}[0-9]{4}[0-9]{12}$/',					// Estonia
		'ES' => '/^ES[0-9]{2}[0-9]{8}[0-9]{12}$/',					// Spain
		'FR' => '/^FR[0-9]{2}[0-9]{10}[A-Z0-9]{13}$/',				// France
		'FI' => '/^FI[0-9]{2}[0-9]{6}[0-9]{8}$/',					// Finland
		'GB' => '/^GB[0-9]{2}[A-Z]{4}[0-9]{14}$/',					// United Kingdom
		'GI' => '/^GI[0-9]{2}[A-Z]{4}[A-Z0-9]{15}$/',				// Gibraltar
		'GR' => '/^GR[0-9]{2}[0-9]{7}[A-Z0-9]{16}$/',				// Greece
		'HR' => '/^HR[0-9]{2}[0-9]{7}[0-9]{10}$/',					// Croatia
		'HU' => '/^HU[0-9]{2}[0-9]{7}[0-9]{1}[0-9]{15}[0-9]{1}$/',	// Hungary
		'IE' => '/^IE[0-9]{2}[A-Z0-9]{4}[0-9]{6}[0-9]{8}$/',		// Ireland
		'IS' => '/^IS[0-9]{2}[0-9]{4}[0-9]{18}$/',					// Iceland
		'IT' => '/^IT[0-9]{2}[A-Z]{1}[0-9]{10}[A-Z0-9]{12}$/',		// Italy
		'LI' => '/^LI[0-9]{2}[0-9]{5}[A-Z0-9]{12}$/',				// Liechtenstein
		'LU' => '/^LU[0-9]{2}[0-9]{3}[A-Z0-9]{13}$/',				// Luxembourg
		'LT' => '/^LT[0-9]{2}[0-9]{5}[0-9]{11}$/',					// Lithuania
		'LV' => '/^LV[0-9]{2}[A-Z]{4}[A-Z0-9]{13}$/',				// Latvia
		'MC' => '/^MC(\d{2})(\d{5})(\d{5})([A-Za-z0-9]{11})(\d{2})$/',	// Monaco
		'ME' => '/^ME(\d{2})(\d{3})(\d{13})(\d{2})$/',				// Montenegro
		'MU' => '/^MU(\d{2})([A-Z]{4})(\d{2})(\d{2})(\d{12})(\d{3})([A-Z]{3})$/',// Mauritius	
		'MK' => '/^MK(\d{2})(\d{3})([A-Za-z0-9]{10})(\d{2})$/',			// Macedonia MK07 250 1200000589 84 3n,10c,2n
		'MT' => '/^MT[0-9]{2}[A-Z]{4}[0-9]{5}[A-Z0-9]{18}$/',			// Malta
		'NC' => '/^NC(\d{2})(\d{5})(\d{5})([A-Za-z0-9]{11})(\d{2})$/',	// New Caledonia
		'NL' => '/^NL[0-9]{2}[A-Z]{4}[0-9]{10}$/',						// The Netherlands
		'NO' => '/^NO[0-9]{2}[0-9]{4}[0-9]{7}$/',					// Norway
		'PF' => '/^PF(\d{2})(\d{5})(\d{5})([A-Za-z0-9]{11})(\d{2})$/',	// French Polynesia
		'PL' => '/^PL[0-9]{2}[0-9]{8}[0-9]{16}$/',					// Poland
		'PM' => '/^PM(\d{2})(\d{5})(\d{5})([A-Za-z0-9]{11})(\d{2})$/',	// Saint Pierre et Miquelon
		'PT' => '/^PT[0-9]{2}[0-9]{8}[0-9]{13}$/',					// Portugal
		'RO' => '/^RO[0-9]{2}[A-Z]{4}[A-Z0-9]{16}$/',				// Romania
		'RS' => '/^RS(\d{2})(\d{3})(\d{13})(\d{2})$/',				// Serbia
		'SA' => '/^SA(\d{2})(\d{2})([A-Za-z0-9]{18})$/',			// Saudi Arabia
		'SE' => '/^SE[0-9]{2}[0-9]{3}[0-9]{17}$/',					// Sweden
		'SI' => '/^SI[0-9]{2}[0-9]{5}[0-9]{8}[0-9]{2}$/', 			// Slovenia
		'SK' => '/^SK[0-9]{2}[0-9]{4}[0-9]{16}$/',					// Slovak Republic
		'SM' => '/^SM(\d{2})([A-Z]{1})(\d{5})(\d{5})([A-Za-z0-9]{12})$/',	// San Marino	
		'TF' => '/^TF(\d{2})(\d{5})(\d{5})([A-Za-z0-9]{11})(\d{2})$/',		// French Southern Territories
		'TN' => '/^TN[0-9]{2}[0-9]{5}[0-9]{15}$/',					// Tunisia
		'TR' => '/^TR[0-9]{2}[0-9]{5}[A-Z0-9]{17}$/',				// Turkey
		'YT' => '/^YT(\d{2})(\d{5})(\d{5})([A-Za-z0-9]{11})(\d{2})$/',		// Mayotte
		'WF' => '/^WF(\d{2})(\d{5})(\d{5})([A-Za-z0-9]{11})(\d{2})$/'		// Wallis and Futuna Islands
	];

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();

        if ($this->notWellFormed === null) {
            $this->notWellFormed = Yii::t('yii', '{attribute} non è ben formato per la nazione scelta.');
        }
        if ($this->wrongCountry === null) {
            $this->wrongCountry = Yii::t('yii', 'Errore nel codice della nazione.');
        }
        if ($this->errorControlChar === null) {
            $this->errorControlChar = Yii::t('yii', 'Errore nel carattere di controllo.');
        }
    }

    /**
     * @inheritdoc
     */
    public function validateAttribute($model, $attribute)
    {
        $value = strtoupper($model->$attribute);

        $country = substr($value, 0, 2);
        if (!array_key_exists($country, $this->_patterns)) {
            $this->addError($model, $attribute, $this->wrongCountry);
            return;
        }
        
        if (!preg_match($this->_patterns[$country], $value)) {
            $this->addError($model, $attribute, $this->notWellFormed);
            return;
        }

        if ($country == 'IT') {
            $format = substr($value, 4) . substr($value, 0, 4);
            $format = str_replace(range('A', 'Z'), range(10, 35), $format);

            $reminder = 0;
            for ($pos = 0; $pos < strlen($format); $pos++) {
                $reminder *= 10;
                $reminder += intval(substr($format, $pos, 1));
                $reminder %= 97;
            }

            if ($reminder != 1) {
                $this->addError($model, $attribute, $this->errorControlChar);
                return;
            }
        }
    }
}