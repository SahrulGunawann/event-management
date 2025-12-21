<?php


namespace Google\Service\WorkloadManager;

class WorkloadmanagerResource extends \Google\Model
{
  
  public $name;
  
  public $serviceAccount;
  
  public $type;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(WorkloadmanagerResource::class, 'Google_Service_WorkloadManager_WorkloadmanagerResource');
