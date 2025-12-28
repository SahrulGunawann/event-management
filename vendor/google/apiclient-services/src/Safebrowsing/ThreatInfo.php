<?php


namespace Google\Service\Safebrowsing;

class ThreatInfo extends \Google\Collection
{
  protected $collection_key = 'threatTypes';
  
  public $platformTypes;
  protected $threatEntriesType = ThreatEntry::class;
  protected $threatEntriesDataType = 'array';
  public $threatEntries;
  
  public $threatEntryTypes;
  
  public $threatTypes;

  
  public function setPlatformTypes($platformTypes)
  {
    $this->platformTypes = $platformTypes;
  }
  
  public function getPlatformTypes()
  {
    return $this->platformTypes;
  }
  
  public function setThreatEntries($threatEntries)
  {
    $this->threatEntries = $threatEntries;
  }
  
  public function getThreatEntries()
  {
    return $this->threatEntries;
  }
  
  public function setThreatEntryTypes($threatEntryTypes)
  {
    $this->threatEntryTypes = $threatEntryTypes;
  }
  
  public function getThreatEntryTypes()
  {
    return $this->threatEntryTypes;
  }
  
  public function setThreatTypes($threatTypes)
  {
    $this->threatTypes = $threatTypes;
  }
  
  public function getThreatTypes()
  {
    return $this->threatTypes;
  }
}


class_alias(ThreatInfo::class, 'Google_Service_Safebrowsing_ThreatInfo');
