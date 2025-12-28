<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSCommonStats extends \Google\Model
{
  
  public $distinctValueCount;
  
  public $nullValueCount;
  
  public $validValueCount;

  
  public function setDistinctValueCount($distinctValueCount)
  {
    $this->distinctValueCount = $distinctValueCount;
  }
  
  public function getDistinctValueCount()
  {
    return $this->distinctValueCount;
  }
  
  public function setNullValueCount($nullValueCount)
  {
    $this->nullValueCount = $nullValueCount;
  }
  
  public function getNullValueCount()
  {
    return $this->nullValueCount;
  }
  
  public function setValidValueCount($validValueCount)
  {
    $this->validValueCount = $validValueCount;
  }
  
  public function getValidValueCount()
  {
    return $this->validValueCount;
  }
}


class_alias(XPSCommonStats::class, 'Google_Service_CloudNaturalLanguage_XPSCommonStats');
