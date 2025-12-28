<?php


namespace Google\Service\GamesConfiguration;

class GamesNumberFormatConfiguration extends \Google\Model
{
  
  public const NUMBER_FORMAT_TYPE_NUMBER_FORMAT_TYPE_UNSPECIFIED = 'NUMBER_FORMAT_TYPE_UNSPECIFIED';
  
  public const NUMBER_FORMAT_TYPE_NUMERIC = 'NUMERIC';
  
  public const NUMBER_FORMAT_TYPE_TIME_DURATION = 'TIME_DURATION';
  
  public const NUMBER_FORMAT_TYPE_CURRENCY = 'CURRENCY';
  
  public $currencyCode;
  
  public $numDecimalPlaces;
  
  public $numberFormatType;
  protected $suffixType = GamesNumberAffixConfiguration::class;
  protected $suffixDataType = '';

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setNumDecimalPlaces($numDecimalPlaces)
  {
    $this->numDecimalPlaces = $numDecimalPlaces;
  }
  
  public function getNumDecimalPlaces()
  {
    return $this->numDecimalPlaces;
  }
  
  public function setNumberFormatType($numberFormatType)
  {
    $this->numberFormatType = $numberFormatType;
  }
  
  public function getNumberFormatType()
  {
    return $this->numberFormatType;
  }
  
  public function setSuffix(GamesNumberAffixConfiguration $suffix)
  {
    $this->suffix = $suffix;
  }
  
  public function getSuffix()
  {
    return $this->suffix;
  }
}


class_alias(GamesNumberFormatConfiguration::class, 'Google_Service_GamesConfiguration_GamesNumberFormatConfiguration');
