<?php


namespace Google\Service\Spanner;

class UpdateInstancePartitionRequest extends \Google\Model
{
  
  public $fieldMask;
  protected $instancePartitionType = InstancePartition::class;
  protected $instancePartitionDataType = '';

  
  public function setFieldMask($fieldMask)
  {
    $this->fieldMask = $fieldMask;
  }
  
  public function getFieldMask()
  {
    return $this->fieldMask;
  }
  
  public function setInstancePartition(InstancePartition $instancePartition)
  {
    $this->instancePartition = $instancePartition;
  }
  
  public function getInstancePartition()
  {
    return $this->instancePartition;
  }
}


class_alias(UpdateInstancePartitionRequest::class, 'Google_Service_Spanner_UpdateInstancePartitionRequest');
