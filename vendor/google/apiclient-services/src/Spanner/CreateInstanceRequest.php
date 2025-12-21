<?php


namespace Google\Service\Spanner;

class CreateInstanceRequest extends \Google\Model
{
  protected $instanceType = Instance::class;
  protected $instanceDataType = '';
  
  public $instanceId;

  
  public function setInstance(Instance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setInstanceId($instanceId)
  {
    $this->instanceId = $instanceId;
  }
  
  public function getInstanceId()
  {
    return $this->instanceId;
  }
}


class_alias(CreateInstanceRequest::class, 'Google_Service_Spanner_CreateInstanceRequest');
