<?php


namespace Google\Service\Compute;

class FutureResourcesSpecLocalSsdPartition extends \Google\Model
{
  public const DISK_INTERFACE_NVME = 'NVME';
  public const DISK_INTERFACE_SCSI = 'SCSI';
  
  public $diskInterface;
  
  public $diskSizeGb;

  
  public function setDiskInterface($diskInterface)
  {
    $this->diskInterface = $diskInterface;
  }
  
  public function getDiskInterface()
  {
    return $this->diskInterface;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
}


class_alias(FutureResourcesSpecLocalSsdPartition::class, 'Google_Service_Compute_FutureResourcesSpecLocalSsdPartition');
