<?php


namespace Google\Service\Genomics;

class WorkerStatus extends \Google\Model
{
  protected $attachedDisksType = DiskStatus::class;
  protected $attachedDisksDataType = 'map';
  protected $bootDiskType = DiskStatus::class;
  protected $bootDiskDataType = '';
  
  public $freeRamBytes;
  
  public $totalRamBytes;
  
  public $uptimeSeconds;

  
  public function setAttachedDisks($attachedDisks)
  {
    $this->attachedDisks = $attachedDisks;
  }
  
  public function getAttachedDisks()
  {
    return $this->attachedDisks;
  }
  
  public function setBootDisk(DiskStatus $bootDisk)
  {
    $this->bootDisk = $bootDisk;
  }
  
  public function getBootDisk()
  {
    return $this->bootDisk;
  }
  
  public function setFreeRamBytes($freeRamBytes)
  {
    $this->freeRamBytes = $freeRamBytes;
  }
  
  public function getFreeRamBytes()
  {
    return $this->freeRamBytes;
  }
  
  public function setTotalRamBytes($totalRamBytes)
  {
    $this->totalRamBytes = $totalRamBytes;
  }
  
  public function getTotalRamBytes()
  {
    return $this->totalRamBytes;
  }
  
  public function setUptimeSeconds($uptimeSeconds)
  {
    $this->uptimeSeconds = $uptimeSeconds;
  }
  
  public function getUptimeSeconds()
  {
    return $this->uptimeSeconds;
  }
}


class_alias(WorkerStatus::class, 'Google_Service_Genomics_WorkerStatus');
