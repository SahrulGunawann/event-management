<?php


namespace Google\Service\MigrationCenterAPI;

class VirtualMachineArchitectureDetails extends \Google\Model
{
  protected $biosType = BiosDetails::class;
  protected $biosDataType = '';
  
  public $cpuArchitecture;
  
  public $cpuManufacturer;
  
  public $cpuName;
  
  public $cpuSocketCount;
  
  public $cpuThreadCount;
  
  public $firmware;
  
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
  
  public function setFirmware($firmware)
  {
    $this->firmware = $firmware;
  }
  
  public function getFirmware()
  {
    return $this->firmware;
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


class_alias(VirtualMachineArchitectureDetails::class, 'Google_Service_MigrationCenterAPI_VirtualMachineArchitectureDetails');
