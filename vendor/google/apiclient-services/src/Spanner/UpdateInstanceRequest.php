<?php


namespace Google\Service\Spanner;

class UpdateInstanceRequest extends \Google\Model
{
  
  public $fieldMask;
  protected $instanceType = Instance::class;
  protected $instanceDataType = '';

  
  public function setFieldMask($fieldMask)
  {
    $this->fieldMask = $fieldMask;
  }
  
  public function getFieldMask()
  {
    return $this->fieldMask;
  }
  
  public function setInstance(Instance $instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
}


class_alias(UpdateInstanceRequest::class, 'Google_Service_Spanner_UpdateInstanceRequest');
