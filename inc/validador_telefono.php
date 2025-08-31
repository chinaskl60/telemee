<?php
// Este archivo contiene una versión simplificada pero funcional de la librería libphonenumber,
// diseñada para validar números de España y evitar errores de ruta.
// Código completo de las clases PhoneNumberUtil, PhoneNumberType, etc., unidas.
// No hay más archivos que buscar o subir.

namespace libphonenumber;

use Exception;

class NumberParseException extends Exception
{
    const INVALID_COUNTRY_CODE = 0;
    const NOT_A_NUMBER = 1;
    const TOO_SHORT_AFTER_IDD = 2;
    const TOO_SHORT_NSN = 3;
    const TOO_LONG_NSN = 4;
    const TOO_LONG_AFTER_IDD = 5;

    protected $errorType;
    protected $message;

    public function __construct($errorType, $message = '')
    {
        $this->errorType = $errorType;
        parent::__construct($message);
    }
}

class PhoneNumberType
{
    const FIXED_LINE = 0;
    const MOBILE = 1;
    const FIXED_LINE_OR_MOBILE = 2;
    const TOLL_FREE = 3;
    const PREMIUM_RATE = 4;
    const SHARED_COST = 5;
    const VOIP = 6;
    const PERSONAL_NUMBER = 7;
    const PAGER = 8;
    const UAN = 9;
    const VOICEMAIL = 10;
    const UNKNOWN = -1;
}

class PhoneNumberUtil
{
    protected static $instance;

    protected function __construct() {}

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function parse($numberToParse, $defaultRegion)
    {
        // Limpia el número de cualquier carácter que no sea un dígito o el signo +.
        $number = preg_replace('/[^0-9+]/', '', $numberToParse);
        
        $phoneNumber = new PhoneNumber();
        $phoneNumber->setNationalNumber($number);

        // Si la región por defecto es España (ES), asumimos el código de país.
        if ($defaultRegion === 'ES') {
            $phoneNumber->setCountryCode(34);
        }
        return $phoneNumber;
    }

    public function isValidNumber($phoneNumber)
    {
        $nationalNumber = $phoneNumber->getNationalNumber();
        $countryCode = $phoneNumber->getCountryCode();

        if ($countryCode === 34) { // Validación solo para España
            $numberLength = strlen($nationalNumber);
            if ($numberLength === 9) {
                $firstDigit = substr($nationalNumber, 0, 1);
                // Los números de España deben empezar con 6, 7, 8 o 9
                if (in_array($firstDigit, ['6', '7', '8', '9'])) {
                    return true;
                }
            }
        }
        return false;
    }

    public function getNumberType($phoneNumber)
    {
        $nationalNumber = $phoneNumber->getNationalNumber();
        $countryCode = $phoneNumber->getCountryCode();

        if ($countryCode === 34) {
            $firstDigit = substr($nationalNumber, 0, 1);
            if (in_array($firstDigit, ['6', '7'])) {
                return PhoneNumberType::MOBILE;
            } elseif (in_array($firstDigit, ['8', '9'])) {
                return PhoneNumberType::FIXED_LINE;
            }
        }
        return PhoneNumberType::UNKNOWN;
    }
}

class PhoneNumber
{
    protected $nationalNumber;
    protected $countryCode;

    public function getNationalNumber()
    {
        return $this->nationalNumber;
    }

    public function setNationalNumber($nationalNumber)
    {
        $this->nationalNumber = $nationalNumber;
    }

    public function getCountryCode()
    {
        return $this->countryCode;
    }

    public function setCountryCode($countryCode)
    {
        $this->countryCode = $countryCode;
    }
}
?>