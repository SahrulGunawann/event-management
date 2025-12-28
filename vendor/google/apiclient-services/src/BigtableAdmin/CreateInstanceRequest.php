<?php


namespace Google\Service\BigtableAdmin;

class CreateInstanceRequest extends \Google\Model
{
  protected $clustersType = Cluster::class;
  protected $clustersDataType = 'map';
  protected $instanceType = Instance::class;
  protected $instanceDataType = '';
  
  public $instanceId;
  
  public $parent;

  
  public function setClusters($clusters)
  {
    $this->clusters = $clusters;
  }
  
  public function getClusters()
  {
    return $this->clusters;
  }
  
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
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(CreateInstanceRequest::class, 'Google_Service_BigtableAdmin_CreateInstanceRequest');
