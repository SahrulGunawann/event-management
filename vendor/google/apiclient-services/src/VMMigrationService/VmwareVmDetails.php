<?php


namespace Google\Service\VMMigrationService;

class VmwareVmDetails extends \Google\Model
{
  
  public const ARCHITECTURE_VM_ARCHITECTURE_UNSPECIFIED = 'VM_ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_VM_ARCHITECTURE_X86_FAMILY = 'VM_ARCHITECTURE_X86_FAMILY';
  
  public const ARCHITECTURE_VM_ARCHITECTURE_ARM64 = 'VM_ARCHITECTURE_ARM64';
  
  public const BOOT_OPTION_BOOT_OPTION_UNSPECIFIED = 'BOOT_OPTION_UNSPECIFIED';
  
  public const BOOT_OPTION_EFI = 'EFI';
  
  public const BOOT_OPTION_BIOS = 'BIOS';
  
  public const POWER_STATE_POWER_STATE_UNSPECIFIED = 'POWER_STATE_UNSPECIFIED';
  
  public const POWER_STATE_ON = 'ON';
  
  public const POWER_STATE_OFF = 'OFF';
  
  public const POWER_STATE_SUSPENDED = 'SUSPENDED';
  
  public $architecture;
  
  public $bootOption;
  
  public $committedStorageMb;
  
  public $cpuCount;
  
  public $datacenterDescription;
  
  public $datacenterId;
  
  public $diskCount;
  
  public $displayName;
  
  public $guestDescription;
  
  public $memoryMb;
  
  public $powerState;
  
  public $uuid;
  
  public $vmId;

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setBootOption($bootOption)
  {
    $this->bootOption = $bootOption;
  }
  
  public function getBootOption()
  {
    return $this->bootOption;
  }
  
  public function setCommittedStorageMb($committedStorageMb)
  {
    $this->committedStorageMb = $committedStorageMb;
  }
  
  public function getCommittedStorageMb()
  {
    return $this->committedStorageMb;
  }
  
  public function setCpuCount($cpuCount)
  {
    $this->cpuCount = $cpuCount;
  }
  
  public function getCpuCount()
  {
    return $this->cpuCount;
  }
  
  public function setDatacenterDescription($datacenterDescription)
  {
    $this->datacenterDescription = $datacenterDescription;
  }
  
  public function getDatacenterDescription()
  {
    return $this->datacenterDescription;
  }
  
  public function setDatacenterId($datacenterId)
  {
    $this->datacenterId = $datacenterId;
  }
  
  public function getDatacenterId()
  {
    return $this->datacenterId;
  }
  
  public function setDiskCount($diskCount)
  {
    $this->diskCount = $diskCount;
  }
  
  public function getDiskCount()
  {
    return $this->diskCount;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGuestDescription($guestDescription)
  {
    $this->guestDescription = $guestDescription;
  }
  
  public function getGuestDescription()
  {
    return $this->guestDescription;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setPowerState($powerState)
  {
    $this->powerState = $powerState;
  }
  
  public function getPowerState()
  {
    return $this->powerState;
  }
  
  public function setUuid($uuid)
  {
    $this->uuid = $uuid;
  }
  
  public function getUuid()
  {
    return $this->uuid;
  }
  
  public function setVmId($vmId)
  {
    $this->vmId = $vmId;
  }
  
  public function getVmId()
  {
    return $this->vmId;
  }
}


class_alias(VmwareVmDetails::class, 'Google_Service_VMMigrationService_VmwareVmDetails');
