<?php


namespace Google\Service\CloudResourceManager;

class Folder extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETE_REQUESTED = 'DELETE_REQUESTED';
  protected $collection_key = 'configuredCapabilities';
  
  public $configuredCapabilities;
  
  public $createTime;
  
  public $deleteTime;
  
  public $displayName;
  
  public $etag;
  
  public $managementProject;
  
  public $name;
  
  public $parent;
  
  public $state;
  
  public $tags;
  
  public $updateTime;

  
  public function setConfiguredCapabilities($configuredCapabilities)
  {
    $this->configuredCapabilities = $configuredCapabilities;
  }
  
  public function getConfiguredCapabilities()
  {
    return $this->configuredCapabilities;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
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
  
  public function setManagementProject($managementProject)
  {
    $this->managementProject = $managementProject;
  }
  
  public function getManagementProject()
  {
    return $this->managementProject;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(Folder::class, 'Google_Service_CloudResourceManager_Folder');
