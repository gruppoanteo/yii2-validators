<?php

namespace anteo\validators;

use anteo\wicman\olo2olo\components\OloMigration;
use Yii;
use yii\validators\Validator;

/**
 * MigrazioneValidator validate a migration code
 * 
 * @author Pietro Bardone <pietro.bardone@gruppoanteo.it>
 * @since 2.0
 */
class MigrazioneValidator extends Validator
{
    /**
     * @var string
     */
    public $notWellFormed;

    protected $timCows = ["10O","11O","12O","13O","14O","15O","16O","17O","18O","19O","1FE","1S1","1S2","1S3","1S4","1S5","1S6","1S7","1S8","1S9","1SA","1SB","1SC","1SD","1SE","1SF","1SG","1SH","1SL","1SM","1SP","1SQ","1SX","1SY","1SZ","ADB","ADD","ADP","ADS","AT5","AT9","AVD","AZO","BDT","BSS","BTD","BTL","BTR","C0W","C1W","C2W","C7W","CBI","CIX","CON","COR","COS","COV","COW","COX","COZ","CQW","CW3","DCE","DCO","DL3","DLU","DVV","E5S","ES5","EZI","FQN","FV1","FV5","FV6","FV7","FV8","FV9","FVA","FVB","FVC","FVH","FVI","FVJ","FVK","FVM","FVN","FVO","FVQ","FVR","FVS","FVU","FVV","FVX","FVY","FVZ","GCP","GDY","GEP","GIE","GIY","GPC","GPI","GPQ","GPY","GYI","IJN","IOO","JOW","JZO","KEA","KJY","KOS","KYY","MFD","MM1","MM5","MMS","N1X","N7V","NMN","NOX","NV5","PKC","PPE","PPF","PPG","PPH","PPI","PPJ","PQH","QYJ","RS5","RSS","S0S","S1S","S4S","SJX","SMS","SNS","SRJ","SXJ","SXY","TC0","TC1","TC2","TC3","TC4","TC5","TC6","TC7","TC8","TC9","TCA","TCD","TCE","TCF","TCI","TCJ","TCN","TCP","TCQ","TCS","TCY","TCZ","TI2","TI3","TK0","TL1","TL4","TL5","TL6","TL7","TL8","TL9","TLB","TLC","TLD","TLE","TLI","TLJ","TLM","TLN","TLO","TLQ","TLS","TLU","TLY","TLZ","TOI","VDM","W1N","W4N","WDW","WIV","WOS","WRM","YQZ","YXW","ZWI"];
    
    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();

        if ($this->notWellFormed === null) {
            $this->notWellFormed = Yii::t('yii', '{attribute} non è un valido.');
        }
    }

    /**
     * @inheritdoc
     */
    public function validateAttribute($model, $attribute)
    {
        $code = strtoupper($model->$attribute);
        
        if (class_exists(OloMigration::class)) {
            if (!OloMigration::validateMigrationCode($code)) {
                $this->addError($model, $attribute, $this->notWellFormed);
                return;
            }
        } else {
            $cow = substr($code, 0, 3);
            $cor = in_array($cow, $this->timCows) ? substr($code, 3, -1) : substr($code, 3, -4);
            $checkcode = substr($code, -1);
            $calculatedCheck = self::calculateCheck($cow.$cor);
            if ($checkcode !== $calculatedCheck) {
                $this->addError($model, $attribute, $this->notWellFormed);
                return;
            }            
        }
    }
    
    /**
     * Calcola il check digit del codice di migrazione seguendo le regole dell'agcom
     * 
     * @link https://www.agcom.it/documents/10179/539231/Allegato+06-10-2009+8/8e1d8546-735b-4ac4-85c7-cdcc201e9c93?version=1.0 Documento originale sul sito agcom
     * @param string $codice Concatenazione di COW e COR (il COS va sempre omesso)
     * @return char Il check digit
     */
    private static function calculateCheck($codice)
    {
        $dispari = [
            1,0,5,7,9,13,15,17,19,21, //0-9
            1,0,5,7,9,13,15,17,19,21, //A-J
            2,4,18,20,11,3,6,8,12,14, //K-T
            16,10,22,25,24,23 //U-Z
        ];
        $i = 1;
        $somma = 0;
        foreach (str_split($codice) as $currentChar) {
            $charHex = ord($currentChar) - 55; //A=10...Z=35
            $charValue = ($charHex > 9) ? $charHex : (int) $currentChar; //I numeri da 0 a 9 vanno presi come sono
            if ($i % 2 == 0) {
                if ($charValue > 9) { 
                    //Per i caratteri pari il valore da sommare riparte da 0 con la A
                    $charValue -= 10;
                }
                $somma += $charValue;
            } else {
                $somma += $dispari[$charValue];
            }
            $i++;
        }
        return chr(($somma % 26) + 65);
    }
    
}