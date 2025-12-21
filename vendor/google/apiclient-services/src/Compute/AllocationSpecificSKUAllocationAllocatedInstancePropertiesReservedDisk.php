<?php


namespace Google\Service\Compute;

class AllocationSpecificSKUAllocationAllocatedInstancePropertiesReservedDisk extends \Google\Model
{
  public const INTERFACE_NVME = 'NVME';
  public const INTERFACE_SCSI = 'SCSI';
  
  public $diskSizeGb;
  
  public $interface;

  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setInterface($interface)
  {
    $this->interface = $interface;
  }
  
  public function getInterface()
  {
    return $this->interface;
  }
}


class_alias(AllocationSpecificSKUAllocationAllocatedInstancePropertiesReservedDisk::class, 'Google_Service_Compute_AllocationSpecificSKUAllocationAllocatedInstancePropertiesReservedDisk');
