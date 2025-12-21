<?php


namespace Google\Service\MigrationCenterAPI;

class MachineDetails extends \Google\Model
{
  
  public const POWER_STATE_POWER_STATE_UNSPECIFIED = 'POWER_STATE_UNSPECIFIED';
  
  public const POWER_STATE_PENDING = 'PENDING';
  
  public const POWER_STATE_ACTIVE = 'ACTIVE';
  
  public const POWER_STATE_SUSPENDING = 'SUSPENDING';
  
  public const POWER_STATE_SUSPENDED = 'SUSPENDED';
  
  public const POWER_STATE_DELETING = 'DELETING';
  
  public const POWER_STATE_DELETED = 'DELETED';
  protected $architectureType = MachineArchitectureDetails::class;
  protected $architectureDataType = '';
  
  public $coreCount;
  
  public $createTime;
  protected $diskPartitionsType = DiskPartitionDetails::class;
  protected $diskPartitionsDataType = '';
  protected $disksType = MachineDiskDetails::class;
  protected $disksDataType = '';
  protected $guestOsType = GuestOsDetails::class;
  protected $guestOsDataType = '';
  
  public $machineName;
  
  public $memoryMb;
  protected $networkType = MachineNetworkDetails::class;
  protected $networkDataType = '';
  protected $platformType = PlatformDetails::class;
  protected $platformDataType = '';
  
  public $powerState;
  
  public $uuid;

  
  public function setArchitecture(MachineArchitectureDetails $architecture)
  {
    $this->architecture = $architecture;
  }
  
  public function getArchitecture()
  {
    return $this->architecture;
  }
  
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
  
  public function setDiskPartitions(DiskPartitionDetails $diskPartitions)
  {
    $this->diskPartitions = $diskPartitions;
  }
  
  public function getDiskPartitions()
  {
    return $this->diskPartitions;
  }
  
  public function setDisks(MachineDiskDetails $disks)
  {
    $this->disks = $disks;
  }
  
  public function getDisks()
  {
    return $this->disks;
  }
  
  public function setGuestOs(GuestOsDetails $guestOs)
  {
    $this->guestOs = $guestOs;
  }
  
  public function getGuestOs()
  {
    return $this->guestOs;
  }
  
  public function setMachineName($machineName)
  {
    $this->machineName = $machineName;
  }
  
  public function getMachineName()
  {
    return $this->machineName;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setNetwork(MachineNetworkDetails $network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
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
  
  public function setUuid($uuid)
  {
    $this->uuid = $uuid;
  }
  
  public function getUuid()
  {
    return $this->uuid;
  }
}


class_alias(MachineDetails::class, 'Google_Service_MigrationCenterAPI_MachineDetails');
