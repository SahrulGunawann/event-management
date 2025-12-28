<?php


namespace Google\Service\Safebrowsing;

class GoogleSecuritySafebrowsingV4ThreatHit extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $clientInfoType = GoogleSecuritySafebrowsingV4ClientInfo::class;
  protected $clientInfoDataType = '';
  protected $entryType = GoogleSecuritySafebrowsingV4ThreatEntry::class;
  protected $entryDataType = '';
  
  public $platformType;
  protected $resourcesType = GoogleSecuritySafebrowsingV4ThreatHitThreatSource::class;
  protected $resourcesDataType = 'array';
  
  public $threatType;
  protected $userInfoType = GoogleSecuritySafebrowsingV4ThreatHitUserInfo::class;
  protected $userInfoDataType = '';

  
  public function setClientInfo(GoogleSecuritySafebrowsingV4ClientInfo $clientInfo)
  {
    $this->clientInfo = $clientInfo;
  }
  
  public function getClientInfo()
  {
    return $this->clientInfo;
  }
  
  public function setEntry(GoogleSecuritySafebrowsingV4ThreatEntry $entry)
  {
    $this->entry = $entry;
  }
  
  public function getEntry()
  {
    return $this->entry;
  }
  
  public function setPlatformType($platformType)
  {
    $this->platformType = $platformType;
  }
  
  public function getPlatformType()
  {
    return $this->platformType;
  }
  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
  
  public function setThreatType($threatType)
  {
    $this->threatType = $threatType;
  }
  
  public function getThreatType()
  {
    return $this->threatType;
  }
  
  public function setUserInfo(GoogleSecuritySafebrowsingV4ThreatHitUserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
}


class_alias(GoogleSecuritySafebrowsingV4ThreatHit::class, 'Google_Service_Safebrowsing_GoogleSecuritySafebrowsingV4ThreatHit');
