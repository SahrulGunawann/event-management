<?php


namespace Google\Service\Container;

class SetAddonsConfigRequest extends \Google\Model
{
  protected $addonsConfigType = AddonsConfig::class;
  protected $addonsConfigDataType = '';
  
  public $clusterId;
  
  public $name;
  
  public $projectId;
  
  public $zone;

  
  public function setAddonsConfig(AddonsConfig $addonsConfig)
  {
    $this->addonsConfig = $addonsConfig;
  }
  
  public function getAddonsConfig()
  {
    return $this->addonsConfig;
  }
  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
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
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(SetAddonsConfigRequest::class, 'Google_Service_Container_SetAddonsConfigRequest');
