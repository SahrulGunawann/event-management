<?php


namespace Google\Service\Safebrowsing;

class ListUpdateRequest extends \Google\Model
{
  protected $constraintsType = Constraints::class;
  protected $constraintsDataType = '';
  public $constraints;
  
  public $platformType;
  
  public $state;
  
  public $threatEntryType;
  
  public $threatType;

  
  public function setConstraints(Constraints $constraints)
  {
    $this->constraints = $constraints;
  }
  
  public function getConstraints()
  {
    return $this->constraints;
  }
  
  public function setPlatformType($platformType)
  {
    $this->platformType = $platformType;
  }
  
  public function getPlatformType()
  {
    return $this->platformType;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setThreatEntryType($threatEntryType)
  {
    $this->threatEntryType = $threatEntryType;
  }
  
  public function getThreatEntryType()
  {
    return $this->threatEntryType;
  }
  
  public function setThreatType($threatType)
  {
    $this->threatType = $threatType;
  }
  
  public function getThreatType()
  {
    return $this->threatType;
  }
}


class_alias(ListUpdateRequest::class, 'Google_Service_Safebrowsing_ListUpdateRequest');
