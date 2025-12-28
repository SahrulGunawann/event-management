<?php


namespace Google\Service\Container;

class UpdateClusterRequest extends \Google\Model
{
  
  public $clusterId;
  
  public $name;
  
  public $projectId;
  protected $updateType = ClusterUpdate::class;
  protected $updateDataType = '';
  
  public $zone;

  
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
  
  public function setUpdate(ClusterUpdate $update)
  {
    $this->update = $update;
  }
  
  public function getUpdate()
  {
    return $this->update;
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


class_alias(UpdateClusterRequest::class, 'Google_Service_Container_UpdateClusterRequest');
