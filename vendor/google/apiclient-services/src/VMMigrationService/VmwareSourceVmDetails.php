<?php


namespace Google\Service\VMMigrationService;

class VmwareSourceVmDetails extends \Google\Collection
{
  
  public const ARCHITECTURE_VM_ARCHITECTURE_UNSPECIFIED = 'VM_ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_VM_ARCHITECTURE_X86_FAMILY = 'VM_ARCHITECTURE_X86_FAMILY';
  
  public const ARCHITECTURE_VM_ARCHITECTURE_ARM64 = 'VM_ARCHITECTURE_ARM64';
  
  public const FIRMWARE_FIRMWARE_UNSPECIFIED = 'FIRMWARE_UNSPECIFIED';
  
  public const FIRMWARE_EFI = 'EFI';
  
  public const FIRMWARE_BIOS = 'BIOS';
  protected $collection_key = 'disks';
  
  public $architecture;
  
  public $committedStorageBytes;
  protected $disksType = VmwareDiskDetails::class;
  protected $disksDataType = 'array';
  
  public $firmware;
  protected $vmCapabilitiesInfoType = VmCapabilities::class;
  protected $vmCapabilitiesInfoDataType = '';

  
  public function setArchitecture($architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
  public function setCommittedStorageBytes($committedStorageBytes)
  {
    $this->committedStorageBytes = $committedStorageBytes;
  }
  
  public function getCommittedStorageBytes()
  {
    return $this->committedStorageBytes;
  }
  
  public function setDisks($disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setFirmware($firmware)
  {
    $this->firmware = $firmware;
  }
  
  public function getFirmware()
  {
    return $this->firmware;
  }
  
  public function setVmCapabilitiesInfo(VmCapabilities $vmCapabilitiesInfo)
  {
    $this->vmCapabilitiesInfo = $vmCapabilitiesInfo;
  }
  
  public function getVmCapabilitiesInfo()
  {
    return $this->vmCapabilitiesInfo;
  }
}


class_alias(VmwareSourceVmDetails::class, 'Google_Service_VMMigrationService_VmwareSourceVmDetails');
