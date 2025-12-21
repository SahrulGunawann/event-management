<?php


namespace Google\Service\FirebaseManagement;

class IosApp extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETED = 'DELETED';
  
  public $apiKeyId;
  
  public $appId;
  
  public $appStoreId;
  
  public $bundleId;
  
  public $displayName;
  
  public $etag;
  
  public $expireTime;
  
  public $name;
  
  public $projectId;
  
  public $state;
  
  public $teamId;

  
  public function setApiKeyId($apiKeyId)
  {
    $this->apiKeyId = $apiKeyId;
  }
  
  public function getApiKeyId()
  {
    return $this->apiKeyId;
  }
  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAppStoreId($appStoreId)
  {
    $this->appStoreId = $appStoreId;
  }
  
  public function getAppStoreId()
  {
    return $this->appStoreId;
  }
  
  public function setBundleId($bundleId)
  {
    $this->bundleId = $bundleId;
  }
  
  public function getBundleId()
  {
    return $this->bundleId;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTeamId($teamId)
  {
    $this->teamId = $teamId;
  }
  
  public function getTeamId()
  {
    return $this->teamId;
  }
}


class_alias(IosApp::class, 'Google_Service_FirebaseManagement_IosApp');
