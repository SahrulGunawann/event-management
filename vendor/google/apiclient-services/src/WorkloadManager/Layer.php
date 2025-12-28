<?php


namespace Google\Service\WorkloadManager;

class Layer extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $applicationType;
  
  public $databaseType;
  protected $instancesType = Instance::class;
  protected $instancesDataType = 'array';
  
  public $sid;

  
  public function setApplicationType($applicationType)
  {
    $this->applicationType = $applicationType;
  }
  
  public function getApplicationType()
  {
    return $this->applicationType;
  }
  
  public function setDatabaseType($databaseType)
  {
    $this->databaseType = $databaseType;
  }
  
  public function getDatabaseType()
  {
    return $this->databaseType;
  }
  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setSid($sid)
  {
    $this->sid = $sid;
  }
  
  public function getSid()
  {
    return $this->sid;
  }
}


class_alias(Layer::class, 'Google_Service_WorkloadManager_Layer');
