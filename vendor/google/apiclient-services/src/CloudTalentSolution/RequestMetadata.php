<?php


namespace Google\Service\CloudTalentSolution;

class RequestMetadata extends \Google\Model
{
  
  public $allowMissingIds;
  protected $deviceInfoType = DeviceInfo::class;
  protected $deviceInfoDataType = '';
  
  public $domain;
  
  public $sessionId;
  
  public $userId;

  
  public function setAllowMissingIds($allowMissingIds)
  {
    $this->allowMissingIds = $allowMissingIds;
  }
  
  public function getAllowMissingIds()
  {
    return $this->allowMissingIds;
  }
  
  public function setDeviceInfo(DeviceInfo $deviceInfo)
  {
    $this->deviceInfo = $deviceInfo;
  }
  
  public function getDeviceInfo()
  {
    return $this->deviceInfo;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setSessionId($sessionId)
  {
    $this->sessionId = $sessionId;
  }
  
  public function getSessionId()
  {
    return $this->sessionId;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(RequestMetadata::class, 'Google_Service_CloudTalentSolution_RequestMetadata');
