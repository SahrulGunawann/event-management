<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4ThreatListDescriptor extends \Google\Model
{
  
  public $platformType;
  
  public $threatEntryType;
  
  public $threatType;

  
  public function setPlatformType($platformType)
  {
    $this->platformType = $platformType;
  }
  
  public function getPlatformType()
  {
    return $this->platformType;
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


class_alias(GoogleSecuritySafebrowsingV4ThreatListDescriptor::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4ThreatListDescriptor');
