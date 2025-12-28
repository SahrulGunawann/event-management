<?php


namespace Google\Service\FirebaseManagement;

class WebApp extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETED = 'DELETED';
  protected $collection_key = 'appUrls';
  
  public $apiKeyId;
  
  public $appId;
  
  public $appUrls;
  
  public $displayName;
  
  public $etag;
  
  public $expireTime;
  
  public $name;
  
  public $projectId;
  
  public $state;
  
  public $webId;

  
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
  
  public function setAppUrls($appUrls)
  {
    $this->appUrls = $appUrls;
  }
  
  public function getAppUrls()
  {
    return $this->appUrls;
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
  
  public function setWebId($webId)
  {
    $this->webId = $webId;
  }
  
  public function getWebId()
  {
    return $this->webId;
  }
}


class_alias(WebApp::class, 'Google_Service_FirebaseManagement_WebApp');
