<?php


namespace Google\Service\CloudSearch;

class EnumValuePair extends \Google\Model
{
  
  public $integerValue;
  
  public $stringValue;

  
  public function setIntegerValue($integerValue)
  {
    $this->integerValue = $integerValue;
  }
  
  public function getIntegerValue()
  {
    return $this->integerValue;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
}


class_alias(EnumValuePair::class, 'Google_Service_CloudSearch_EnumValuePair');
