<?php


namespace Google\Service\DeploymentManager;

class DeploymentmanagerResource extends \Google\Collection
{
  protected $collection_key = 'warnings';
  protected $accessControlType = ResourceAccessControl::class;
  protected $accessControlDataType = '';
  
  public $finalProperties;
  
  public $id;
  
  public $insertTime;
  
  public $manifest;
  
  public $name;
  
  public $properties;
  
  public $type;
  protected $updateType = ResourceUpdate::class;
  protected $updateDataType = '';
  
  public $updateTime;
  
  public $url;
  protected $warningsType = DeploymentmanagerResourceWarnings::class;
  protected $warningsDataType = 'array';

  
  public function setAccessControl(ResourceAccessControl $accessControl)
  {
    $this->accessControl = $accessControl;
  }
  
  public function getAccessControl()
  {
    return $this->accessControl;
  }
  
  public function setFinalProperties($finalProperties)
  {
    $this->finalProperties = $finalProperties;
  }
  
  public function getFinalProperties()
  {
    return $this->finalProperties;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInsertTime($insertTime)
  {
    $this->insertTime = $insertTime;
  }
  
  public function getInsertTime()
  {
    return $this->insertTime;
  }
  
  public function setManifest($manifest)
  {
    $this->manifest = $manifest;
  }
  
  public function getManifest()
  {
    return $this->manifest;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdate(ResourceUpdate $update)
  {
    $this->update = $update;
  }
  
  public function getUpdate()
  {
    return $this->update;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(DeploymentmanagerResource::class, 'Google_Service_DeploymentManager_DeploymentmanagerResource');
