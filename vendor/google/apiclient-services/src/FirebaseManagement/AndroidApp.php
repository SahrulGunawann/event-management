<?php


namespace Google\Service\FirebaseManagement;

class AndroidApp extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETED = 'DELETED';
  protected $collection_key = 'sha256Hashes';
  
  public $apiKeyId;
  
  public $appId;
  
  public $displayName;
  
  public $etag;
  
  public $expireTime;
  
  public $name;
  
  public $packageName;
  
  public $projectId;
  
  public $sha1Hashes;
  
  public $sha256Hashes;
  
  public $state;

  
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
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setSha1Hashes($sha1Hashes)
  {
    $this->sha1Hashes = $sha1Hashes;
  }
  
  public function getSha1Hashes()
  {
    return $this->sha1Hashes;
  }
  
  public function setSha256Hashes($sha256Hashes)
  {
    $this->sha256Hashes = $sha256Hashes;
  }
  
  public function getSha256Hashes()
  {
    return $this->sha256Hashes;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(AndroidApp::class, 'Google_Service_FirebaseManagement_AndroidApp');
