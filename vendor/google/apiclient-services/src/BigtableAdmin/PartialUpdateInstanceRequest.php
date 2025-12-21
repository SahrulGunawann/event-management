<?php


namespace Google\Service\BigtableAdmin;

class PartialUpdateInstanceRequest extends \Google\Model
{
  protected $instanceType = Instance::class;
  protected $instanceDataType = '';
  
  public $updateMask;

  
  public function setInstance(Instance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(PartialUpdateInstanceRequest::class, 'Google_Service_BigtableAdmin_PartialUpdateInstanceRequest');
