<?php


namespace Google\Service\Safebrowsing;

class ThreatMatch extends \Google\Model
{
  
  public $cacheDuration;
  
  public $platformType;
  protected $threatDataType = '';
  public $threat;
  protected $threatEntryMetadataType = ThreatEntryMetadata::class;
  protected $threatEntryMetadataDataType = '';
  public $threatEntryMetadata;
  
  public $threatEntryType;
  
  public $threatType;

  
  public function setCacheDuration($cacheDuration)
  {
    $this->cacheDuration = $cacheDuration;
  }
  
  public function getCacheDuration()
  {
    return $this->cacheDuration;
  }
  
  public function setPlatformType($platformType)
  {
    $this->platformType = $platformType;
  }
  
  public function getPlatformType()
  {
    return $this->platformType;
  }
  
  public function setThreat(ThreatEntry $threat)
  {
    $this->threat = $threat;
  }
  
  public function getThreat()
  {
    return $this->threat;
  }
  
  public function setThreatEntryMetadata(ThreatEntryMetadata $threatEntryMetadata)
  {
    $this->threatEntryMetadata = $threatEntryMetadata;
  }
  
  public function getThreatEntryMetadata()
  {
    return $this->threatEntryMetadata;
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


class_alias(ThreatMatch::class, 'Google_Service_Safebrowsing_ThreatMatch');
