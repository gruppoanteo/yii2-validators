## Yii2 Validators (Italian IDs, IBAN, Migration Code)

Lightweight validators for Yii Framework 2.0 models:
- Codice Fiscale (Italian Tax Code)
- Partita IVA (Italian VAT Number)
- IBAN (with checksum, IT-specific control where applicable)
- Migration Code (AGCOM migration code used by Italian telco operators)

Provided by Marco Curatitoli at HalService. Mantained by Pietro Bardone at Anteo Impresa Sociale.

### Requirements
- PHP compatible with Yii 2
- Yii 2.x (`yiisoft/yii2`)

### Installation
Install via Composer:

```bash
composer require anteo/yii2-validators
```

### Namespace
Classes currently live under the `anteo\validators` namespace.

Import them in your models like:

```php
use anteo\validators\CodiceFiscaleValidator;
use anteo\validators\PartitaIvaValidator;
use anteo\validators\IbanValidator;
use anteo\validators\MigrazioneValidator;
```

If you rely on Yii's short syntax inside `rules()`, use the fully-qualified class name strings as shown below.

### Usage
Add validators to your model `rules()`.

#### Codice Fiscale
Validates format, name/surname consonant rules, gender, birth date, birthplace (ISTAT code) and control character.

```php
public function rules()
{
    return [
        // Minimal usage (only structure + control char)
        [['codice_fiscale'], anteo\validators\CodiceFiscaleValidator::class],

        // Full validation with personal data matching
        ['codice_fiscale', anteo\validators\CodiceFiscaleValidator::class, {
            'surname'    => function($model){ return $model->surname; }, // string or closure
            'name'       => function($model){ return $model->name; },
            'gender'     => anteo\validators\CodiceFiscaleValidator::GENDER_FEMALE, // or 'M'/'F'
            'birthDay'   => function($model){ return (int)date('d', strtotime($model->birth_date)); }, // dd
            'birthMonth' => function($model){ return (int)date('m', strtotime($model->birth_date)); }, // mm
            'birthYear'  => function($model){ return (int)date('y', strtotime($model->birth_date)); }, // yy (two digits)
            'istatCode'  => function($model){ return $model->birthplace_istat_code; }, // e.g. 'H501'
        }],
    ];
}
```

Customizable messages (all optional): `notString`, `wrongLength`, `errorSurname`, `errorName`, `errorGender`, `errorBirthDay`, `errorBirthMonth`, `errorBirthYear`, `errorIstatCode`, `errorControlChar`.

Notes:
- `birthYear` expects two digits (yy).
- For females, day is checked using the official +40 rule.
- Month letters are validated against the official mapping.

#### Partita IVA
Validates numeric format, length (11), optional province ISTAT code, and checksum.

```php
public function rules()
{
    return [
        ['partita_iva', anteo\validators\PartitaIvaValidator::class],

        // With province ISTAT whitelist
        ['partita_iva', anteo\validators\PartitaIvaValidator::class, {
            'provCodeList' => function(){
                return ['001','002','003']; // provide your allowed ISTAT province codes
            },
        }],
    ];
}
```

Customizable messages (all optional): `notNumeric`, `wrongLength`, `errorProvCode`, `errorControlChar`.

#### IBAN
Validates the structure using per-country regex and, for Italy (`IT`), verifies the control using mod 97.

```php
public function rules()
{
    return [
        ['iban', anteo\validators\IbanValidator::class],
    ];
}
```

Customizable messages (all optional): `notWellFormed`, `wrongCountry`, `errorControlChar`.

Supported patterns include many EU/EEA countries plus other territories (see `_patterns` in the validator for the full list).

#### Migration Code (AGCOM)
Validates Italian telco migration codes (COW/COR/COS + check digit). If `OloMigration` from `anteo\wicman\olo2olo` is available, it will be used; otherwise a built-in checker validates the code and check digit per AGCOM rules.

```php
public function rules()
{
    return [
        ['migration_code', anteo\validators\MigrazioneValidator::class],
    ];
}
```

Customizable messages (optional): `notWellFormed`.

### Internationalization
Default error messages are provided via `Yii::t('yii', ...)` and are in Italian. You can override any message by setting the corresponding property in the validator configuration inside `rules()`.

### License
BSD 3-Clause. See `composer.json`.

### Authors and Credits
- Original authors: Simone Vallana, Diego Tibi
- Maintainers: Gruppo Anteo

### Notes
- This package is intended for Yii2. The validators extend `yii\validators\Validator` and are designed to be used inside model `rules()`.
- If you need to use a different namespace in your project, you can create aliases or adjust Composer autoload to map `anteo\\validators` accordingly.


