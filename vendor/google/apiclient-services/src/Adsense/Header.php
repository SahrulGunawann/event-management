<?php


namespace Google\Service\Adsense;

class Header extends \Google\Model
{
  
  public const TYPE_HEADER_TYPE_UNSPECIFIED = 'HEADER_TYPE_UNSPECIFIED';
  
  public const TYPE_DIMENSION = 'DIMENSION';
  
  public const TYPE_METRIC_TALLY = 'METRIC_TALLY';
  
  public const TYPE_METRIC_RATIO = 'METRIC_RATIO';
  
  public const TYPE_METRIC_CURRENCY = 'METRIC_CURRENCY';
  
  public const TYPE_METRIC_MILLISECONDS = 'METRIC_MILLISECONDS';
  
  public const TYPE_METRIC_DECIMAL = 'METRIC_DECIMAL';
  
  public $currencyCode;
  
  public $name;
  
  public $type;

  
  public function setCurrencyCode($currencyCode)
  {
    $this->currencyCode = $currencyCode;
  }
  
  public function getCurrencyCode()
  {
    return $this->currencyCode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Header::class, 'Google_Service_Adsense_Header');
