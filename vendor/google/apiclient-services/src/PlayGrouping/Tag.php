<?php


namespace Google\Service\PlayGrouping;

class Tag extends \Google\Model
{
  
  public $booleanValue;
  
  public $int64Value;
  
  public $key;
  
  public $stringValue;
  
  public $timeValue;

  
  public function setBooleanValue($booleanValue)
  {
    $this->booleanValue = $booleanValue;
  }
  
  public function getBooleanValue()
  {
    return $this->booleanValue;
  }
  
  public function setInt64Value($int64Value)
  {
    $this->int64Value = $int64Value;
  }
  
  public function getInt64Value()
  {
    return $this->int64Value;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setStringValue($stringValue)
  {
    $this->stringValue = $stringValue;
  }
  
  public function getStringValue()
  {
    return $this->stringValue;
  }
  
  public function setTimeValue($timeValue)
  {
    $this->timeValue = $timeValue;
  }
  
  public function getTimeValue()
  {
    return $this->timeValue;
  }
}


class_alias(Tag::class, 'Google_Service_PlayGrouping_Tag');
