<?php


namespace Google\Service\VMMigrationService;

class AzureVmDetails extends \Google\Collection
{
  
  public const ARCHITECTURE_VM_ARCHITECTURE_UNSPECIFIED = 'VM_ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_VM_ARCHITECTURE_X86_FAMILY = 'VM_ARCHITECTURE_X86_FAMILY';
  
  public const ARCHITECTURE_VM_ARCHITECTURE_ARM64 = 'VM_ARCHITECTURE_ARM64';
  
  public const BOOT_OPTION_BOOT_OPTION_UNSPECIFIED = 'BOOT_OPTION_UNSPECIFIED';
  
  public const BOOT_OPTION_EFI = 'EFI';
  
  public const BOOT_OPTION_BIOS = 'BIOS';
  
  public const POWER_STATE_POWER_STATE_UNSPECIFIED = 'POWER_STATE_UNSPECIFIED';
  
  public const POWER_STATE_STARTING = 'STARTING';
  
  public const POWER_STATE_RUNNING = 'RUNNING';
  
  public const POWER_STATE_STOPPING = 'STOPPING';
  
  public const POWER_STATE_STOPPED = 'STOPPED';
  
  public const POWER_STATE_DEALLOCATING = 'DEALLOCATING';
  
  public const POWER_STATE_DEALLOCATED = 'DEALLOCATED';
  
  public const POWER_STATE_UNKNOWN = 'UNKNOWN';
  protected $collection_key = 'disks';
  
  public $architecture;
  
  public $bootOption;
  
  public $committedStorageMb;
  
  public $computerName;
  
  public $cpuCount;
  
  public $diskCount;
  protected $disksType = Disk::class;
  protected $disksDataType = 'array';
  
  public $memoryMb;
  protected $osDescriptionType = OSDescription::class;
  protected $osDescriptionDataType = '';
  protected $osDiskType = OSDisk::class;
  protected $osDiskDataType = '';
  
  public $powerState;
  
  public $tags;
  
  public $vmId;
  
  public $vmSize;

  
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
  
  public function setComputerName($computerName)
  {
    $this->computerName = $computerName;
  }
  
  public function getComputerName()
  {
    return $this->computerName;
  }
  
  public function setCpuCount($cpuCount)
  {
    $this->cpuCount = $cpuCount;
  }
  
  public function getCpuCount()
  {
    return $this->cpuCount;
  }
  
  public function setDiskCount($diskCount)
  {
    $this->diskCount = $diskCount;
  }
  
  public function getDiskCount()
  {
    return $this->diskCount;
  }
  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setOsDescription(OSDescription $osDescription)
  {
    $this->osDescription = $osDescription;
  }
  
  public function getOsDescription()
  {
    return $this->osDescription;
  }
  
  public function setOsDisk(OSDisk $osDisk)
  {
    $this->osDisk = $osDisk;
  }
  
  public function getOsDisk()
  {
    return $this->osDisk;
  }
  
  public function setPowerState($powerState)
  {
    $this->powerState = $powerState;
  }
  
  public function getPowerState()
  {
    return $this->powerState;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setVmId($vmId)
  {
    $this->vmId = $vmId;
  }
  
  public function getVmId()
  {
    return $this->vmId;
  }
  
  public function setVmSize($vmSize)
  {
    $this->vmSize = $vmSize;
  }
  
  public function getVmSize()
  {
    return $this->vmSize;
  }
}


class_alias(AzureVmDetails::class, 'Google_Service_VMMigrationService_AzureVmDetails');
