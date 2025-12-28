<?php


namespace Google\Service\Dataproc;

class RddPartitionInfo extends \Google\Collection
{
  protected $collection_key = 'executors';
  
  public $blockName;
  
  public $diskUsed;
  
  public $executors;
  
  public $memoryUsed;
  
  public $storageLevel;

  
  public function setBlockName($blockName)
  {
    $this->blockName = $blockName;
  }
  
  public function getBlockName()
  {
    return $this->blockName;
  }
  
  public function setDiskUsed($diskUsed)
  {
    $this->diskUsed = $diskUsed;
  }
  
  public function getDiskUsed()
  {
    return $this->diskUsed;
  }
  
  public function setExecutors($executors)
  {
    $this->executors = $executors;
  }
  
  public function getExecutors()
  {
    return $this->executors;
  }
  
  public function setMemoryUsed($memoryUsed)
  {
    $this->memoryUsed = $memoryUsed;
  }
  
  public function getMemoryUsed()
  {
    return $this->memoryUsed;
  }
  
  public function setStorageLevel($storageLevel)
  {
    $this->storageLevel = $storageLevel;
  }
  
  public function getStorageLevel()
  {
    return $this->storageLevel;
  }
}


class_alias(RddPartitionInfo::class, 'Google_Service_Dataproc_RddPartitionInfo');
