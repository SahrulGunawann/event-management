<?php


namespace Google\Service\TagManager;

class Workspace extends \Google\Model
{
  
  public $accountId;
  
  public $containerId;
  
  public $description;
  
  public $fingerprint;
  
  public $name;
  
  public $path;
  
  public $tagManagerUrl;
  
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
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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
  
  public function setWorkspaceId($workspaceId)
  {
    $this->workspaceId = $workspaceId;
  }
  
  public function getWorkspaceId()
  {
    return $this->workspaceId;
  }
}


class_alias(Workspace::class, 'Google_Service_TagManager_Workspace');
