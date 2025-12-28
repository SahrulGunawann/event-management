<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4FetchThreatListUpdatesRequestListUpdateRequest extends \Google\Model
{
  protected $constraintsType = GoogleSecuritySafebrowsingV4FetchThreatListUpdatesRequestListUpdateRequestConstraints::class;
  protected $constraintsDataType = '';
  
  public $platformType;
  
  public $state;
  
  public $threatEntryType;
  
  public $threatType;

  
  public function setConstraints(GoogleSecuritySafebrowsingV4FetchThreatListUpdatesRequestListUpdateRequestConstraints $constraints)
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


class_alias(GoogleSecuritySafebrowsingV4FetchThreatListUpdatesRequestListUpdateRequest::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4FetchThreatListUpdatesRequestListUpdateRequest');
