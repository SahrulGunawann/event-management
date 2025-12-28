<?php


namespace Google\Service\Container;

class SetMasterAuthRequest extends \Google\Model
{
  
  public const ACTION_UNKNOWN = 'UNKNOWN';
  
  public const ACTION_SET_PASSWORD = 'SET_PASSWORD';
  
  public const ACTION_GENERATE_PASSWORD = 'GENERATE_PASSWORD';
  
  public const ACTION_SET_USERNAME = 'SET_USERNAME';
  
  public $action;
  
  public $clusterId;
  
  public $name;
  
  public $projectId;
  protected $updateType = MasterAuth::class;
  protected $updateDataType = '';
  
  public $zone;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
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
  
  public function setUpdate(MasterAuth $update)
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


class_alias(SetMasterAuthRequest::class, 'Google_Service_Container_SetMasterAuthRequest');
