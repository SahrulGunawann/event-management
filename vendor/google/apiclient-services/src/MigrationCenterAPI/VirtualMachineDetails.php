<?php


namespace Google\Service\MigrationCenterAPI;

class VirtualMachineDetails extends \Google\Model
{
  
  public $coreCount;
  
  public $createTime;
  protected $guestOsType = GuestOsDetails::class;
  protected $guestOsDataType = '';
  
  public $memoryMb;
  
  public $osFamily;
  
  public $osName;
  
  public $osVersion;
  protected $platformType = PlatformDetails::class;
  protected $platformDataType = '';
  
  public $powerState;
  
  public $vcenterFolder;
  
  public $vcenterUrl;
  
  public $vcenterVmId;
  protected $vmArchitectureType = VirtualMachineArchitectureDetails::class;
  protected $vmArchitectureDataType = '';
  protected $vmDisksType = VirtualMachineDiskDetails::class;
  protected $vmDisksDataType = '';
  
  public $vmName;
  protected $vmNetworkType = VirtualMachineNetworkDetails::class;
  protected $vmNetworkDataType = '';
  
  public $vmUuid;

  
  public function setCoreCount($coreCount)
  {
    $this->coreCount = $coreCount;
  }
  
  public function getCoreCount()
  {
    return $this->coreCount;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setGuestOs(GuestOsDetails $guestOs)
  {
    $this->guestOs = $guestOs;
  }
  
  public function getGuestOs()
  {
    return $this->guestOs;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setOsFamily($osFamily)
  {
    $this->osFamily = $osFamily;
  }
  
  public function getOsFamily()
  {
    return $this->osFamily;
  }
  
  public function setOsName($osName)
  {
    $this->osName = $osName;
  }
  
  public function getOsName()
  {
    return $this->osName;
  }
  
  public function setOsVersion($osVersion)
  {
    $this->osVersion = $osVersion;
  }
  
  public function getOsVersion()
  {
    return $this->osVersion;
  }
  
  public function setPlatform(PlatformDetails $platform)
  {
    $this->platform = $platform;
  }
  
  public function getPlatform()
  {
    return $this->platform;
  }
  
  public function setPowerState($powerState)
  {
    $this->powerState = $powerState;
  }
  
  public function getPowerState()
  {
    return $this->powerState;
  }
  
  public function setVcenterFolder($vcenterFolder)
  {
    $this->vcenterFolder = $vcenterFolder;
  }
  
  public function getVcenterFolder()
  {
    return $this->vcenterFolder;
  }
  
  public function setVcenterUrl($vcenterUrl)
  {
    $this->vcenterUrl = $vcenterUrl;
  }
  
  public function getVcenterUrl()
  {
    return $this->vcenterUrl;
  }
  
  public function setVcenterVmId($vcenterVmId)
  {
    $this->vcenterVmId = $vcenterVmId;
  }
  
  public function getVcenterVmId()
  {
    return $this->vcenterVmId;
  }
  
  public function setVmArchitecture(VirtualMachineArchitectureDetails $vmArchitecture)
  {
    $this->vmArchitecture = $vmArchitecture;
  }
  
  public function getVmArchitecture()
  {
    return $this->vmArchitecture;
  }
  
  public function setVmDisks(VirtualMachineDiskDetails $vmDisks)
  {
    $this->vmDisks = $vmDisks;
  }
  
  public function getVmDisks()
  {
    return $this->vmDisks;
  }
  
  public function setVmName($vmName)
  {
    $this->vmName = $vmName;
  }
  
  public function getVmName()
  {
    return $this->vmName;
  }
  
  public function setVmNetwork(VirtualMachineNetworkDetails $vmNetwork)
  {
    $this->vmNetwork = $vmNetwork;
  }
  
  public function getVmNetwork()
  {
    return $this->vmNetwork;
  }
  
  public function setVmUuid($vmUuid)
  {
    $this->vmUuid = $vmUuid;
  }
  
  public function getVmUuid()
  {
    return $this->vmUuid;
  }
}


class_alias(VirtualMachineDetails::class, 'Google_Service_MigrationCenterAPI_VirtualMachineDetails');
