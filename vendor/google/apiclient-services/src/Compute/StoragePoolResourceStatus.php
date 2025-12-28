<?php


namespace Google\Service\Compute;

class StoragePoolResourceStatus extends \Google\Model
{
  
  public $diskCount;
  
  public $exapoolMaxReadIops;
  
  public $exapoolMaxReadThroughput;
  
  public $exapoolMaxWriteIops;
  
  public $exapoolMaxWriteThroughput;
  
  public $lastResizeTimestamp;
  
  public $maxTotalProvisionedDiskCapacityGb;
  
  public $poolUsedCapacityBytes;
  
  public $poolUsedIops;
  
  public $poolUsedThroughput;
  
  public $poolUserWrittenBytes;
  
  public $totalProvisionedDiskCapacityGb;
  
  public $totalProvisionedDiskIops;
  
  public $totalProvisionedDiskThroughput;

  
  public function setDiskCount($diskCount)
  {
    $this->diskCount = $diskCount;
  }
  
  public function getDiskCount()
  {
    return $this->diskCount;
  }
  
  public function setExapoolMaxReadIops($exapoolMaxReadIops)
  {
    $this->exapoolMaxReadIops = $exapoolMaxReadIops;
  }
  
  public function getExapoolMaxReadIops()
  {
    return $this->exapoolMaxReadIops;
  }
  
  public function setExapoolMaxReadThroughput($exapoolMaxReadThroughput)
  {
    $this->exapoolMaxReadThroughput = $exapoolMaxReadThroughput;
  }
  
  public function getExapoolMaxReadThroughput()
  {
    return $this->exapoolMaxReadThroughput;
  }
  
  public function setExapoolMaxWriteIops($exapoolMaxWriteIops)
  {
    $this->exapoolMaxWriteIops = $exapoolMaxWriteIops;
  }
  
  public function getExapoolMaxWriteIops()
  {
    return $this->exapoolMaxWriteIops;
  }
  
  public function setExapoolMaxWriteThroughput($exapoolMaxWriteThroughput)
  {
    $this->exapoolMaxWriteThroughput = $exapoolMaxWriteThroughput;
  }
  
  public function getExapoolMaxWriteThroughput()
  {
    return $this->exapoolMaxWriteThroughput;
  }
  
  public function setLastResizeTimestamp($lastResizeTimestamp)
  {
    $this->lastResizeTimestamp = $lastResizeTimestamp;
  }
  
  public function getLastResizeTimestamp()
  {
    return $this->lastResizeTimestamp;
  }
  
  public function setMaxTotalProvisionedDiskCapacityGb($maxTotalProvisionedDiskCapacityGb)
  {
    $this->maxTotalProvisionedDiskCapacityGb = $maxTotalProvisionedDiskCapacityGb;
  }
  
  public function getMaxTotalProvisionedDiskCapacityGb()
  {
    return $this->maxTotalProvisionedDiskCapacityGb;
  }
  
  public function setPoolUsedCapacityBytes($poolUsedCapacityBytes)
  {
    $this->poolUsedCapacityBytes = $poolUsedCapacityBytes;
  }
  
  public function getPoolUsedCapacityBytes()
  {
    return $this->poolUsedCapacityBytes;
  }
  
  public function setPoolUsedIops($poolUsedIops)
  {
    $this->poolUsedIops = $poolUsedIops;
  }
  
  public function getPoolUsedIops()
  {
    return $this->poolUsedIops;
  }
  
  public function setPoolUsedThroughput($poolUsedThroughput)
  {
    $this->poolUsedThroughput = $poolUsedThroughput;
  }
  
  public function getPoolUsedThroughput()
  {
    return $this->poolUsedThroughput;
  }
  
  public function setPoolUserWrittenBytes($poolUserWrittenBytes)
  {
    $this->poolUserWrittenBytes = $poolUserWrittenBytes;
  }
  
  public function getPoolUserWrittenBytes()
  {
    return $this->poolUserWrittenBytes;
  }
  
  public function setTotalProvisionedDiskCapacityGb($totalProvisionedDiskCapacityGb)
  {
    $this->totalProvisionedDiskCapacityGb = $totalProvisionedDiskCapacityGb;
  }
  
  public function getTotalProvisionedDiskCapacityGb()
  {
    return $this->totalProvisionedDiskCapacityGb;
  }
  
  public function setTotalProvisionedDiskIops($totalProvisionedDiskIops)
  {
    $this->totalProvisionedDiskIops = $totalProvisionedDiskIops;
  }
  
  public function getTotalProvisionedDiskIops()
  {
    return $this->totalProvisionedDiskIops;
  }
  
  public function setTotalProvisionedDiskThroughput($totalProvisionedDiskThroughput)
  {
    $this->totalProvisionedDiskThroughput = $totalProvisionedDiskThroughput;
  }
  
  public function getTotalProvisionedDiskThroughput()
  {
    return $this->totalProvisionedDiskThroughput;
  }
}


class_alias(StoragePoolResourceStatus::class, 'Google_Service_Compute_StoragePoolResourceStatus');
