<?php


namespace Google\Service\WorkloadManager;

class IAMPermission extends \Google\Model
{
  
  public $granted;
  
  public $name;

  
  public function setGranted($granted)
  {
    $this->granted = $granted;
  }
  
  public function getGranted()
  {
    return $this->granted;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(IAMPermission::class, 'Google_Service_WorkloadManager_IAMPermission');
