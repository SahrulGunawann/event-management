<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4FetchThreatListUpdatesResponseListUpdateResponse extends \Google\Collection
{
  protected $collection_key = 'removals';
  protected $additionsType = GoogleSecuritySafebrowsingV4ThreatEntrySet::class;
  protected $additionsDataType = 'array';
  protected $checksumType = GoogleSecuritySafebrowsingV4Checksum::class;
  protected $checksumDataType = '';
  
  public $newClientState;
  
  public $platformType;
  protected $removalsType = GoogleSecuritySafebrowsingV4ThreatEntrySet::class;
  protected $removalsDataType = 'array';
  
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
  
  public function setChecksum(GoogleSecuritySafebrowsingV4Checksum $checksum)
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


class_alias(GoogleSecuritySafebrowsingV4FetchThreatListUpdatesResponseListUpdateResponse::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4FetchThreatListUpdatesResponseListUpdateResponse');
