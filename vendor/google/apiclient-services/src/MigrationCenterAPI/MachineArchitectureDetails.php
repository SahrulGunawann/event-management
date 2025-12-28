<?php


namespace Google\Service\MigrationCenterAPI;

class MachineArchitectureDetails extends \Google\Model
{
  
  public const FIRMWARE_TYPE_FIRMWARE_TYPE_UNSPECIFIED = 'FIRMWARE_TYPE_UNSPECIFIED';
  
  public const FIRMWARE_TYPE_BIOS = 'BIOS';
  
  public const FIRMWARE_TYPE_EFI = 'EFI';
  
  public const HYPERTHREADING_CPU_HYPER_THREADING_UNSPECIFIED = 'CPU_HYPER_THREADING_UNSPECIFIED';
  
  public const HYPERTHREADING_DISABLED = 'DISABLED';
  
  public const HYPERTHREADING_ENABLED = 'ENABLED';
  protected $biosType = BiosDetails::class;
  protected $biosDataType = '';
  
  public $cpuArchitecture;
  
  public $cpuManufacturer;
  
  public $cpuName;
  
  public $cpuSocketCount;
  
  public $cpuThreadCount;
  
  public $firmwareType;
  
  public $hyperthreading;
  
  public $vendor;

  
  public function setBios(BiosDetails $bios)
  {
    $this->bios = $bios;
  }
  
  public function getBios()
  {
    return $this->bios;
  }
  
  public function setCpuArchitecture($cpuArchitecture)
  {
    $this->cpuArchitecture = $cpuArchitecture;
  }
  
  public function getCpuArchitecture()
  {
    return $this->cpuArchitecture;
  }
  
  public function setCpuManufacturer($cpuManufacturer)
  {
    $this->cpuManufacturer = $cpuManufacturer;
  }
  
  public function getCpuManufacturer()
  {
    return $this->cpuManufacturer;
  }
  
  public function setCpuName($cpuName)
  {
    $this->cpuName = $cpuName;
  }
  
  public function getCpuName()
  {
    return $this->cpuName;
  }
  
  public function setCpuSocketCount($cpuSocketCount)
  {
    $this->cpuSocketCount = $cpuSocketCount;
  }
  
  public function getCpuSocketCount()
  {
    return $this->cpuSocketCount;
  }
  
  public function setCpuThreadCount($cpuThreadCount)
  {
    $this->cpuThreadCount = $cpuThreadCount;
  }
  
  public function getCpuThreadCount()
  {
    return $this->cpuThreadCount;
  }
  
  public function setFirmwareType($firmwareType)
  {
    $this->firmwareType = $firmwareType;
  }
  
  public function getFirmwareType()
  {
    return $this->firmwareType;
  }
  
  public function setHyperthreading($hyperthreading)
  {
    $this->hyperthreading = $hyperthreading;
  }
  
  public function getHyperthreading()
  {
    return $this->hyperthreading;
  }
  
  public function setVendor($vendor)
  {
    $this->vendor = $vendor;
  }
  
  public function getVendor()
  {
    return $this->vendor;
  }
}


class_alias(MachineArchitectureDetails::class, 'Google_Service_MigrationCenterAPI_MachineArchitectureDetails');
