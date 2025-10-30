<?php

namespace anteo\validators;

use Yii;
use yii\validators\Validator;

/**
 * CodiceFiscaleValidator validates that the attribute value is a well formed codice fiscale, following official "Agenzia delle Entrate" specifications.
 * 
 * @author Pietro Bardone <pietro.bardone@gruppoanteo.it>
 * @since 2.0
 */
class CodiceFiscaleValidator extends Validator
{
    const GENDER_MALE = 'M';
    const GENDER_FEMALE = 'F';
    
    /**
     * @var string|closure specify the surname.
     * This can be either a string or an anonymous function returning a string.
     * If the latter, the signature should be as follows,
     *
     * ```php
     * function ($model, $attribute)
     * ```
     *
     */
    public $surname;
    /**
     * @var string|closure specify the name.
     * This can be either a string or an anonymous function returning a string.
     * If the latter, the signature should be as follows,
     *
     * ```php
     * function ($model, $attribute)
     * ```
     *
     */
    public $name;
    /**
     * @var string specify the gender.
     * This can be either a string and can be set to 'M' or 'F'.
     * If you want, you can use the constants CodiceFiscaleValidator::GENDER_MALE or CodiceFiscaleValidator::GENDER_FEMALE.
     */
    public $gender;
    /**
     * @var integer|closure specify the day of birth in the dd format.
     * This can be either an integer or an anonymous function returning an integer.
     * If the latter, the signature should be as follows,
     *
     * ```php
     * function ($model, $attribute)
     * ```
     *
     */
    public $birthDay;
    /**
     * @var integer|closure specify the month of birth in the mm format.
     * This can be either an integer or an anonymous function returning an integer.
     * If the latter, the signature should be as follows,
     *
     * ```php
     * function ($model, $attribute)
     * ```
     *
     */
    public $birthMonth;
    /**
     * @var integer|closure specify the year of birth in the yy format.
     * This can be either an integer or an anonymous function returning an integer.
     * If the latter, the signature should be as follows,
     *
     * ```php
     * function ($model, $attribute)
     * ```
     *
     */
    public $birthYear;
    /**
     * @var string|closure specify the ISTAT code of the birth place.
     * This can be either a string or an anonymous function returning a string.
     * If the latter, the signature should be as follows,
     *
     * ```php
     * function ($model, $attribute)
     * ```
     *
     */
    public $istatCode;
    /**
     * @var string user-defined error message used when the value is not a string.
     */
    public $notString;
    /**
     * @var string user-defined error message used when the length of the value is wrong.
     */
    public $wrongLength;
    /**
     * @var string user-defined error message used when the surname does not match the surname code found in the value.
     */
    public $errorSurname;
    /**
     * @var string user-defined error message used when the name does not match the name code found in the value.
     */
    public $errorName;
    /**
     * @var string user-defined error message used when the gender does not match the information about gender found in the value.
     */
    public $errorGender;
    /**
     * @var string user-defined error message used when the birthDay does not match the information about birth day found in the value.
     */
    public $errorBirthDay;
    /**
     * @var string user-defined error message used when the birthMonth does not match the information about birth month found in the value.
     */
    public $errorBirthMonth;
    /**
     * @var string user-defined error message used when the birthYear does not match the information about birth year found in the value.
     */
    public $errorBirthYear;
    /**
     * @var string user-defined error message used when the istatCode does not match the information about the ISTAT code of the birth place found in the value.
     */
    public $errorIstatCode;
    /**
     * @var string user-defined error message used when the control char value is wrong.
     */
    public $errorControlChar;
    /**
     * Array of consonants
     * @var array 
     */
    private $consonants = ['B', 'C', 'D', 'F', 'G', 'H', 'J', 'K', 'L', 'M', 'N', 'P', 'Q', 'R', 'S', 'T', 'V', 'W', 'X', 'Y', 'Z'];
    /**
      * Array of vocals
      * @var array 
      */
    private $vocals = ['A', 'E', 'I', 'O', 'U'];
    /**
      * Month mapping
      * @var array 
      */
    private $month = [1  => 'A',  2 => 'B',  3 => 'C',  4 => 'D',  5 => 'E', 6  => 'H',  7 => 'L',  8 => 'M',  9 => 'P', 10 => 'R', 11 => 'S', 12 => 'T'];
    /**
      * Number substitutions
      * @var array 
      */
    private $substitutions = ['L' => 0, 'M' => 1, 'N' => 2, 'P' => 3, 'Q' => 4, 'R' => 5, 'S' => 6, 'T' => 7, 'U' => 8, 'V' => 9];

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();

        if ($this->notString === null) {
            $this->notString = Yii::t('yii', '{attribute} deve essere una stringa.');
        }
        if ($this->wrongLength === null) {
            $this->wrongLength = Yii::t('yii', 'La lunghezza di {attribute} deve essere di 16 caratteri.');
        }
        if ($this->errorSurname === null) {
            $this->errorSurname = Yii::t('yii', 'Cognome non corrispondente.');
        }
        if ($this->errorName === null) {
            $this->errorName = Yii::t('yii', 'Nome non corrispondente.');
        }
        if ($this->errorGender === null) {
            $this->errorGender = Yii::t('yii', 'Sesso non corrispondente.');
        }
        if ($this->errorBirthDay === null) {
            $this->errorBirthDay = Yii::t('yii', 'Giorno di nascita non corrispondente.');
        }
        if ($this->errorBirthMonth === null) {
            $this->errorBirthMonth = Yii::t('yii', 'Mese di nascita non corrispondente.');
        }
        if ($this->errorBirthYear === null) {
            $this->errorBirthYear = Yii::t('yii', 'Anno di nascita non corrispondente.');
        }
        if ($this->errorIstatCode === null) {
            $this->errorIstatCode = Yii::t('yii', 'Luogo di nascita non corrispondente.');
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

        if (is_callable($this->surname)) {
            $this->surname = call_user_func($this->surname, $model, $attribute);
        }
        if (is_callable($this->name)) {
            $this->name = call_user_func($this->name, $model, $attribute);
        }
        if (is_callable($this->gender)) {
            $this->gender = call_user_func($this->gender, $model, $attribute);
        }
        if (is_callable($this->birthYear)) {
            $this->birthYear = call_user_func($this->birthYear, $model, $attribute);
        }
        if (is_callable($this->birthMonth)) {
            $this->birthMonth = call_user_func($this->birthMonth, $model, $attribute);
        }
        if (is_callable($this->birthDay)) {
            $this->birthDay = call_user_func($this->birthDay, $model, $attribute);
        }
        if (is_callable($this->istatCode)) {
            $this->istatCode = call_user_func($this->istatCode, $model, $attribute);
        }

        if (!is_string($value)) {
            $this->addError($model, $attribute, $this->notString);
            return;
        }

        if (strlen($value) != 16) {
            $this->addError($model, $attribute, $this->wrongLength);
            return;
        }

        $newValue = $this->calcSubstitutions($value);
        
        if (!$this->checkCognome(substr($newValue, 0, 3))) {
            $this->addError($model, $attribute, $this->errorSurname);
        }
        
        if (!$this->checkNome(substr($newValue, 3, 3))) {
            $this->addError($model, $attribute, $this->errorName);
        }
        
        if (!$this->checkSesso()) {
            $this->addError($model, $attribute, $this->errorGender);
        }
        
        if (!$this->checkDataAnno(substr($newValue, 6, 2))) {
            $this->addError($model, $attribute, $this->errorBirthYear);
        }
        
        if (!$this->checkDataMese(substr($newValue, 8, 1))) {
            $this->addError($model, $attribute, $this->errorBirthMonth);
        }
        
        if (!$this->checkDataGiorno(substr($newValue, 9, 2))) {
            $this->addError($model, $attribute, $this->errorBirthDay);
        }
        
        if (!$this->checkCodIstat(substr($newValue, 11, 4))) {
            $this->addError($model, $attribute, $this->errorIstatCode);
        }
        
        if (!$this->checkControlChar($value)) {
            $this->addError($model, $attribute, $this->errorControlChar);
        }
    }
    
    private function calcSubstitutions($value)
    {
        $k = substr($value, 6, 1);
        if (ctype_alpha($k) && in_array($k, array_keys($this->substitutions))) {
            $value = substr_replace($value, $this->substitutions[$k], 6, 1);
        }
        
        $k = substr($value, 7, 1);
        if (ctype_alpha($k) && in_array($k, array_keys($this->substitutions))) {
            $value = substr_replace($value, $this->substitutions[$k], 7, 1);
        }
        
        $k = substr($value, 9, 1);
        if (ctype_alpha($k) && in_array($k, array_keys($this->substitutions))) {
            $value = substr_replace($value, $this->substitutions[$k], 9, 1);
        }
        
        $k = substr($value, 10, 1);
        if (ctype_alpha($k) && in_array($k, array_keys($this->substitutions))) {
            $value = substr_replace($value, $this->substitutions[$k], 10, 1);
        }
        
        $k = substr($value, 12, 1);
        if (ctype_alpha($k) && in_array($k, array_keys($this->substitutions))) {
            $value = substr_replace($value, $this->substitutions[$k], 12, 1);
        }
        
        $k = substr($value, 13, 1);
        if (ctype_alpha($k) && in_array($k, array_keys($this->substitutions))) {
            $value = substr_replace($value, $this->substitutions[$k], 13, 1);
        }
        
        $k = substr($value, 14, 1);
        if (ctype_alpha($k) && in_array($k, array_keys($this->substitutions))) {
            $value = substr_replace($value, $this->substitutions[$k], 14, 1);
        }
        
        return $value;
    }
    
    private function checkCognome($value)
    {
        $surname = strtoupper($this->surname);
        $out = '';
        
        if (!ctype_alpha($value) || strlen($surname) < 2) {
            return false;
        }
        
        $consIndex = 0;
        foreach (str_split($surname) as $c) {
            if (in_array($c, $this->consonants) && $consIndex < 3) {
                $out .= $c;
                $consIndex++;
            }
        }
        
        if (strlen($out) < 3) {
            $vocIndex = 0;
            foreach (str_split($surname) as $c) {
                if (in_array($c, $this->vocals) && $consIndex < 3 && strlen($out) < 3) {
                    $out .= $c;
                    $vocIndex++;
                }
            }
        }
        
        if (strlen($out) < 3) {
            $out .= 'X';
        }
        
        if ($value != $out) {
            return false;
        } else {
            return true;
        }
    }
    
    private function checkNome($value)
    {
        $name = strtoupper($this->name);
        $out = '';
        
        if (!ctype_alpha($value) || strlen($name) < 2) {
            return false;
        }
        
        $consIndex = 0;
        foreach (str_split($name) as $c) {
            if (in_array($c, $this->consonants) && $consIndex < 4) {
                $out .= $c;
                $consIndex++;
            }
        }
        if (strlen($out) == 4) {
            $out = substr_replace($out, '', 1, 1);
        }
        
        if (strlen($out) < 3) {
            $vocIndex = 0;
            foreach (str_split($name) as $c) {
                if (in_array($c, $this->vocals) && $consIndex < 3 && strlen($out) < 3) {
                    $out .= $c;
                    $vocIndex++;
                }
            }
        }
        
        if (strlen($out) < 3) {
            $out .= 'X';
        }
        
        if ($value != $out) {
            return false;
        } else {
            return true;
        }
    }
    
    private function checkSesso()
    {
        $gender = $this->gender;
        
        if ($gender != self::GENDER_MALE && $gender != self::GENDER_FEMALE) {
            return false;
        } else {
            return true;
        }
    }
    
    private function checkDataAnno($value)
    {
        $anno = $this->birthYear;
        
        if (!is_numeric($anno) || !ctype_digit($value)) {
            return false;
        }
        
        $anno = intval($anno);
        
        if ($value != $anno) {
            return false;
        } else {
            return true;
        }
    }
    
    private function checkDataMese($value)
    {
        $mese = $this->birthMonth;
        
        if (!is_numeric($mese) || !ctype_alpha($value) && ($value < 1 || $value > 12)) {
            return false;
        }
        
        $mese = intval($mese);
        
        if ($value != $this->month[$mese]) {
            return false;
        } else {
            return true;
        }
    }
    
    private function checkDataGiorno($value)
    {
        $giorno = $this->birthDay;
        
        if (!is_numeric($giorno) || !ctype_digit($value) && ($value < 1 || $value > 31)) {
            return false;
        }
        
        $giorno = intval($giorno);
        
        if ($this->gender == self::GENDER_FEMALE) {
            $giorno += 40;
        }
        
        if ($value != $giorno) {
            return false;
        } else {
            return true;
        }
    }
    
    private function checkCodIstat($value)
    {
        $istatCode = strtoupper($this->istatCode);
        
        if (!ctype_alnum($istatCode) || !ctype_alnum($value)) {
            return false;
        }
        
        if ($value != $istatCode) {
            return false;
        } else {
            return true;
        }
    }
    
    private function checkControlChar($value)
    {
        $code = 0;
        
        foreach (str_split(substr($value, 0, -1)) as $k => $v) {
            if ($k % 2 == 0) {
                if (($c = $this->codePari($v)) === false) {
                    return false;
                } else {
                    $code += $c;
                }
            } else {
                if (($c = $this->codeDispari($v)) === false) {
                    return false;
                } else {
                    $code += $c;
                }
            }
        }
        
        $hash = $code % 26;
        $controlChar = chr($hash + 65);
        
        if ($controlChar != substr($value, 15, 1)) {
            return false;
        } else {
            return true;
        }
    }
    
    private function codeDispari($symb)
    {
		if ($symb == 'A' || $symb == '0') {
			$codice = 0;
		}
		else if ($symb == 'B' || $symb == '1') {
			$codice = 1;
		}
		else if ($symb == 'C' || $symb == '2') {
			$codice = 2;
		}
		else if ($symb == 'D' || $symb == '3') {
			$codice = 3;
		}
		else if ($symb == 'E' || $symb == '4') {
			$codice = 4;
		}
		else if ($symb == 'F' || $symb == '5') {
			$codice = 5;
		}
		else if ($symb == 'G' || $symb == '6') {
			$codice = 6;
		}
		else if ($symb == 'H' || $symb == '7') {
			$codice = 7;
		}
		else if ($symb == 'I' || $symb == '8') {
			$codice = 8;
		}
		else if ($symb == 'J' || $symb == '9') {
			$codice = 9;
		}
		else if ($symb == 'K') {
			$codice = 10;
		}
		else if ($symb == 'L') {
			$codice = 11;
		}
		else if ($symb == 'M') {
			$codice = 12;
		}
		else if ($symb == 'N') {
			$codice = 13;
		}
		else if ($symb == 'O') {
			$codice = 14;
		}
		else if ($symb == 'P') {
			$codice = 15;
		}
		else if ($symb == 'Q') {
			$codice = 16;
		}
		else if ($symb == 'R') {
			$codice = 17;
		}
		else if ($symb == 'S') {
			$codice = 18;
		}
		else if ($symb == 'T') {
			$codice = 19;
		}
		else if ($symb == 'U') {
			$codice = 20;
		}
		else if ($symb == 'V') {
			$codice = 21;
		}
		else if ($symb == 'W') {
			$codice = 22;
		}
		else if ($symb == 'X') {
			$codice = 23;
		}
		else if ($symb == 'Y') {
			$codice = 24;
		}
		else if ($symb == 'Z') {
			$codice = 25;
		}
		else {
			$codice = false;
		}
		return $codice;
	}
	
	private function codePari($symb)
    {
		if ($symb == 'A' || $symb == '0') {
			$codice = 1;
		}
		else if ($symb == 'B' || $symb == '1') {
			$codice = 0;
		}
		else if ($symb == 'C' || $symb == '2') {
			$codice = 5;
		}
		else if ($symb == 'D' || $symb == '3') {
			$codice = 7;
		}
		else if ($symb == 'E' || $symb == '4') {
			$codice = 9;
		}
		else if ($symb == 'F' || $symb == '5') {
			$codice = 13;
		}
		else if ($symb == 'G' || $symb == '6') {
			$codice = 15;
		}
		else if ($symb == 'H' || $symb == '7') {
			$codice = 17;
		}
		else if ($symb == 'I' || $symb == '8') {
			$codice = 19;
		}
		else if ($symb == 'J' || $symb == '9') {
			$codice = 21;
		}
		else if ($symb == 'K') {
			$codice = 2;
		}
		else if ($symb == 'L') {
			$codice = 4;
		}
		else if ($symb == 'M') {
			$codice = 18;
		}
		else if ($symb == 'N') {
			$codice = 20;
		}
		else if ($symb == 'O') {
			$codice = 11;
		}
		else if ($symb == 'P') {
			$codice = 3;
		}
		else if ($symb == 'Q') {
			$codice = 6;
		}
		else if ($symb == 'R') {
			$codice = 8;
		}
		else if ($symb == 'S') {
			$codice = 12;
		}
		else if ($symb == 'T') {
			$codice = 14;
		}
		else if ($symb == 'U') {
			$codice = 16;
		}
		else if ($symb == 'V') {
			$codice = 10;
		}
		else if ($symb == 'W') {
			$codice = 22;
		}
		else if ($symb == 'X') {
			$codice = 25;
		}
		else if ($symb == 'Y') {
			$codice = 24;
		}
		else if ($symb == 'Z') {
			$codice = 23;
		}
		else {
			$codice = false;
		}
		return $codice;
	}
}