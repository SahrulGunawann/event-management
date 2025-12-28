<?php


namespace Google\Service\Safebrowsing;

class ListUpdateResponse extends \Google\Collection
{
  protected $collection_key = 'removals';
  protected $additionsType = ThreatEntrySet::class;
  protected $additionsDataType = 'array';
  public $additions;
  protected $checksumType = Checksum::class;
  protected $checksumDataType = '';
  public $checksum;
  
  public $newClientState;
  
  public $platformType;
  protected $removalsType = ThreatEntrySet::class;
  protected $removalsDataType = 'array';
  public $removals;
  
  public $responseType;
  
  public $threatEntryType;
  
  public $threatType;

  
  public function setAdditions($additions)
  {
    $this->additions = $additions;
  }
  
  public function getAdditions()
  {
    return $this->additions;
  }
  
  public function setChecksum(Checksum $checksum)
  {
    $this->checksum = $checksum;
  }
  
  public function getChecksum()
  {
    return $this->checksum;
  }
  
  public function setNewClientState($newClientState)
  {
    $this->newClientState = $newClientState;
  }
  
  public function getNewClientState()
  {
    return $this->newClientState;
  }
  
  public function setPlatformType($platformType)
  {
    $this->platformType = $platformType;
  }
  
  public function getPlatformType()
  {
    return $this->platformType;
  }
  
  public function setRemovals($removals)
  {
    $this->removals = $removals;
  }
  
  public function getRemovals()
  {
    return $this->removals;
  }
  
  public function setResponseType($responseType)
  {
    $this->responseType = $responseType;
  }
  
  public function getResponseType()
  {
    return $this->responseType;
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


class_alias(ListUpdateResponse::class, 'Google_Service_Safebrowsing_ListUpdateResponse');
