<?php


namespace Google\Service\Spanner;

class CreateInstancePartitionMetadata extends \Google\Model
{
  
  public $cancelTime;
  
  public $endTime;
  protected $instancePartitionType = InstancePartition::class;
  protected $instancePartitionDataType = '';
  
  public $startTime;

  
  public function setCancelTime($cancelTime)
  {
    $this->cancelTime = $cancelTime;
  }
  
  public function getCancelTime()
  {
    return $this->cancelTime;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setInstancePartition(InstancePartition $instancePartition)
  {
    $this->instancePartition = $instancePartition;
  }
  
  public function getInstancePartition()
  {
    return $this->instancePartition;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(CreateInstancePartitionMetadata::class, 'Google_Service_Spanner_CreateInstancePartitionMetadata');
