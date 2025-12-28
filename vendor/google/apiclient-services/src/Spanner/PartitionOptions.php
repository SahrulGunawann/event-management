<?php


namespace Google\Service\Spanner;

class PartitionOptions extends \Google\Model
{
  
  public $maxPartitions;
  
  public $partitionSizeBytes;

  
  public function setMaxPartitions($maxPartitions)
  {
    $this->maxPartitions = $maxPartitions;
  }
  
  public function getMaxPartitions()
  {
    return $this->maxPartitions;
  }
  
  public function setPartitionSizeBytes($partitionSizeBytes)
  {
    $this->partitionSizeBytes = $partitionSizeBytes;
  }
  
  public function getPartitionSizeBytes()
  {
    return $this->partitionSizeBytes;
  }
}


class_alias(PartitionOptions::class, 'Google_Service_Spanner_PartitionOptions');
