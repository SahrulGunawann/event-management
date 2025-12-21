<?php


namespace Google\Service\Dataproc;

class RddStorageInfo extends \Google\Collection
{
  protected $collection_key = 'partitions';
  protected $dataDistributionType = RddDataDistribution::class;
  protected $dataDistributionDataType = 'array';
  
  public $diskUsed;
  
  public $memoryUsed;
  
  public $name;
  
  public $numCachedPartitions;
  
  public $numPartitions;
  protected $partitionsType = RddPartitionInfo::class;
  protected $partitionsDataType = 'array';
  
  public $rddStorageId;
  
  public $storageLevel;

  
  public function setDataDistribution($dataDistribution)
  {
    $this->dataDistribution = $dataDistribution;
  }
  
  public function getDataDistribution()
  {
    return $this->dataDistribution;
  }
  
  public function setDiskUsed($diskUsed)
  {
    $this->diskUsed = $diskUsed;
  }
  
  public function getDiskUsed()
  {
    return $this->diskUsed;
  }
  
  public function setMemoryUsed($memoryUsed)
  {
    $this->memoryUsed = $memoryUsed;
  }
  
  public function getMemoryUsed()
  {
    return $this->memoryUsed;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNumCachedPartitions($numCachedPartitions)
  {
    $this->numCachedPartitions = $numCachedPartitions;
  }
  
  public function getNumCachedPartitions()
  {
    return $this->numCachedPartitions;
  }
  
  public function setNumPartitions($numPartitions)
  {
    $this->numPartitions = $numPartitions;
  }
  
  public function getNumPartitions()
  {
    return $this->numPartitions;
  }
  
  public function setPartitions($partitions)
  {
    $this->partitions = $partitions;
  }
  
  public function getPartitions()
  {
    return $this->partitions;
  }
  
  public function setRddStorageId($rddStorageId)
  {
    $this->rddStorageId = $rddStorageId;
  }
  
  public function getRddStorageId()
  {
    return $this->rddStorageId;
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


class_alias(RddStorageInfo::class, 'Google_Service_Dataproc_RddStorageInfo');
