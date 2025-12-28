<?php


namespace Google\Service\TagManager;

class GtagConfig extends \Google\Collection
{
  protected $collection_key = 'parameter';
  
  public $accountId;
  
  public $containerId;
  
  public $fingerprint;
  
  public $gtagConfigId;
  protected $parameterType = Parameter::class;
  protected $parameterDataType = 'array';
  
  public $path;
  
  public $tagManagerUrl;
  
  public $type;
  
  public $workspaceId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setContainerId($containerId)
  {
    $this->containerId = $containerId;
  }
  
  public function getContainerId()
  {
    return $this->containerId;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setGtagConfigId($gtagConfigId)
  {
    $this->gtagConfigId = $gtagConfigId;
  }
  
  public function getGtagConfigId()
  {
    return $this->gtagConfigId;
  }
  
  public function setParameter($parameter)
  {
    $this->parameter = $parameter;
  }
  
  public function getParameter()
  {
    return $this->parameter;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setTagManagerUrl($tagManagerUrl)
  {
    $this->tagManagerUrl = $tagManagerUrl;
  }
  
  public function getTagManagerUrl()
  {
    return $this->tagManagerUrl;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setWorkspaceId($workspaceId)
  {
    $this->workspaceId = $workspaceId;
  }
  
  public function getWorkspaceId()
  {
    return $this->workspaceId;
  }
}


class_alias(GtagConfig::class, 'Google_Service_TagManager_GtagConfig');
