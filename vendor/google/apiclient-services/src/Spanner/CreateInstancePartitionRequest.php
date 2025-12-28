<?php


namespace Google\Service\Spanner;

class CreateInstancePartitionRequest extends \Google\Model
{
  protected $instancePartitionType = InstancePartition::class;
  protected $instancePartitionDataType = '';
  
  public $instancePartitionId;

  
  public function setInstancePartition(InstancePartition $instancePartition)
  {
    $this->instancePartition = $instancePartition;
  }
  
  public function getInstancePartition()
  {
    return $this->instancePartition;
  }
  
  public function setInstancePartitionId($instancePartitionId)
  {
    $this->instancePartitionId = $instancePartitionId;
  }
  
  public function getInstancePartitionId()
  {
    return $this->instancePartitionId;
  }
}


class_alias(CreateInstancePartitionRequest::class, 'Google_Service_Spanner_CreateInstancePartitionRequest');
