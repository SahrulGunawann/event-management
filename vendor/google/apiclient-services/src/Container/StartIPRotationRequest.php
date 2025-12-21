<?php


namespace Google\Service\Container;

class StartIPRotationRequest extends \Google\Model
{
  
  public $clusterId;
  
  public $name;
  
  public $projectId;
  
  public $rotateCredentials;
  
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
  
  public function setRotateCredentials($rotateCredentials)
  {
    $this->rotateCredentials = $rotateCredentials;
  }
  
  public function getRotateCredentials()
  {
    return $this->rotateCredentials;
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


class_alias(StartIPRotationRequest::class, 'Google_Service_Container_StartIPRotationRequest');
