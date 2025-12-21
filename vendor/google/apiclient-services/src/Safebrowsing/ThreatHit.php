<?php


namespace Google\Service\Safebrowsing;

class ThreatHit extends \Google\Collection
{
  protected $collection_key = 'resources';
  protected $clientInfoType = ClientInfo::class;
  protected $clientInfoDataType = '';
  public $clientInfo;
  protected $entryType = ThreatEntry::class;
  protected $entryDataType = '';
  public $entry;
  
  public $platformType;
  protected $resourcesType = ThreatSource::class;
  protected $resourcesDataType = 'array';
  public $resources;
  
  public $threatType;
  protected $userInfoType = UserInfo::class;
  protected $userInfoDataType = '';
  public $userInfo;

  
  public function setClientInfo(ClientInfo $clientInfo)
  {
    $this->clientInfo = $clientInfo;
  }
  
  public function getClientInfo()
  {
    return $this->clientInfo;
  }
  
  public function setEntry(ThreatEntry $entry)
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
  
  public function setUserInfo(UserInfo $userInfo)
  {
    $this->userInfo = $userInfo;
  }
  
  public function getUserInfo()
  {
    return $this->userInfo;
  }
}


class_alias(ThreatHit::class, 'Google_Service_Safebrowsing_ThreatHit');
