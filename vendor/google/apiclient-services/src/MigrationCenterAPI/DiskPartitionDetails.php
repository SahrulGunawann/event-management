<?php


namespace Google\Service\MigrationCenterAPI;

class DiskPartitionDetails extends \Google\Model
{
  
  public $freeSpaceBytes;
  protected $partitionsType = DiskPartitionList::class;
  protected $partitionsDataType = '';
  
  public $totalCapacityBytes;

  
  public function setFreeSpaceBytes($freeSpaceBytes)
  {
    $this->freeSpaceBytes = $freeSpaceBytes;
  }
  
  public function getFreeSpaceBytes()
  {
    return $this->freeSpaceBytes;
  }
  
  public function setPartitions(DiskPartitionList $partitions)
  {
    $this->partitions = $partitions;
  }
  
  public function getPartitions()
  {
    return $this->partitions;
  }
  
  public function setTotalCapacityBytes($totalCapacityBytes)
  {
    $this->totalCapacityBytes = $totalCapacityBytes;
  }
  
  public function getTotalCapacityBytes()
  {
    return $this->totalCapacityBytes;
  }
}


class_alias(DiskPartitionDetails::class, 'Google_Service_MigrationCenterAPI_DiskPartitionDetails');
