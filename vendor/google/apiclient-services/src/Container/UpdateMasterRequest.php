<?php


namespace Google\Service\Container;

class UpdateMasterRequest extends \Google\Model
{
  
  public $clusterId;
  
  public $masterVersion;
  
  public $name;
  
  public $projectId;
  
  public $zone;

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setMasterVersion($masterVersion)
  {
    $this->masterVersion = $masterVersion;
  }
  
  public function getMasterVersion()
  {
    return $this->masterVersion;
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


class_alias(UpdateMasterRequest::class, 'Google_Service_Container_UpdateMasterRequest');
