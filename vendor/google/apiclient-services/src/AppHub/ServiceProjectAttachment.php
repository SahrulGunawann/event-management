<?php


namespace Google\Service\AppHub;

class ServiceProjectAttachment extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public $createTime;
  
  public $name;
  
  public $serviceProject;
  
  public $state;
  
  public $uid;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceProject($serviceProject)
  {
    $this->serviceProject = $serviceProject;
  }
  
  public function getServiceProject()
  {
    return $this->serviceProject;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
}


class_alias(ServiceProjectAttachment::class, 'Google_Service_AppHub_ServiceProjectAttachment');
