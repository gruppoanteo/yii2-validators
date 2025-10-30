<?php

namespace anteo\validators;

use Yii;
use yii\validators\Validator;

/**
 * PartitaIvaValidator validates that the attribute value is a well formed partita IVA, following official "Agenzia delle Entrate" specifications.
 * 
 * @author Pietro Bardone <pietro.bardone@gruppoanteo.it>
 * @since 2.0
 */
class PartitaIvaValidator extends Validator
{
    /**
     * @var array|closure specifies all the possible province ISTAT code.
     * This can be either an array or an anonymous function returning an array.
     * If the latter, the signature should be as follows,
     *
     * ```php
     * function ($model, $attribute)
     * ```
     *
     */
    public $provCodeList;
    /**
     * @var string user-defined error message used when the value is not a numeric string.
     */
    public $notNumeric;
    /**
     * @var string user-defined error message used when the length of the value is wrong.
     */
    public $wrongLength;
    /**
     * @var string user-defined error message used when the province ISTAT code is wrong.
     */
    public $errorProvCode;
    /**
     * @var string user-defined error message used when the control char value is wrong.
     */
    public $errorControlChar;

    /**
     * @inheritdoc
     */
    public function init()
    {
        parent::init();

        if ($this->notNumeric === null) {
            $this->notNumeric = Yii::t('yii', '{attribute} deve essere una stringa numerica.');
        }
        if ($this->wrongLength === null) {
            $this->wrongLength = Yii::t('yii', 'La lunghezza di {attribute} deve essere di 11 caratteri.');
        }
        if ($this->errorProvCode === null) {
            $this->errorProvCode = Yii::t('yii', 'Errore nel codice della provincia.');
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
        $value = $model->$attribute;

        if (is_callable($this->provCodeList)) {
            $this->provCodeList = call_user_func($this->provCodeList, $model, $attribute);
        }

        if (!is_numeric($value)) {
            $this->addError($model, $attribute, $this->notNumeric);
            return;
        }

        if (strlen($value) != 11) {
            $this->addError($model, $attribute, $this->wrongLength);
            return;
        }

        $provCode = substr($value, 7, 3);
        if ($this->provCodeList !== null && !in_array($provCode, $this->provCodeList)) {
            $this->addError($model, $attribute, $this->errorProvCode);
            return;
        }

        $checkSum = 0;
        foreach (str_split($value) as $k => $v) {
            $v = (int)$v;
            if (($k % 2) == 0) {
                $checkSum += $v;
            } else {
                if ($v < 5) {
                    $checkSum += $v * 2;
                } else {
                    $checkSum += ($v * 2 + 1) % 10;
                }
            }
        }
        if ($checkSum % 10 !== 0) {
            $this->addError($model, $attribute, $this->errorControlChar);
        }
    }
}