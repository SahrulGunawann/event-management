<?php


namespace Google\Service\VMMigrationService;

class AwsVmDetails extends \Google\Collection
{
  
  public const ARCHITECTURE_VM_ARCHITECTURE_UNSPECIFIED = 'VM_ARCHITECTURE_UNSPECIFIED';
  
  public const ARCHITECTURE_I386 = 'I386';
  
  public const ARCHITECTURE_X86_64 = 'X86_64';
  
  public const ARCHITECTURE_ARM64 = 'ARM64';
  
  public const ARCHITECTURE_X86_64_MAC = 'X86_64_MAC';
  
  public const BOOT_OPTION_BOOT_OPTION_UNSPECIFIED = 'BOOT_OPTION_UNSPECIFIED';
  
  public const BOOT_OPTION_EFI = 'EFI';
  
  public const BOOT_OPTION_BIOS = 'BIOS';
  
  public const POWER_STATE_POWER_STATE_UNSPECIFIED = 'POWER_STATE_UNSPECIFIED';
  
  public const POWER_STATE_ON = 'ON';
  
  public const POWER_STATE_OFF = 'OFF';
  
  public const POWER_STATE_SUSPENDED = 'SUSPENDED';
  
  public const POWER_STATE_PENDING = 'PENDING';
  
  public const VIRTUALIZATION_TYPE_VM_VIRTUALIZATION_TYPE_UNSPECIFIED = 'VM_VIRTUALIZATION_TYPE_UNSPECIFIED';
  
  public const VIRTUALIZATION_TYPE_HVM = 'HVM';
  
  public const VIRTUALIZATION_TYPE_PARAVIRTUAL = 'PARAVIRTUAL';
  protected $collection_key = 'securityGroups';
  
  public $architecture;
  
  public $bootOption;
  
  public $committedStorageMb;
  
  public $cpuCount;
  
  public $diskCount;
  
  public $displayName;
  
  public $instanceType;
  
  public $memoryMb;
  
  public $osDescription;
  
  public $powerState;
  protected $securityGroupsType = AwsSecurityGroup::class;
  protected $securityGroupsDataType = 'array';
  
  public $sourceDescription;
  
  public $sourceId;
  
  public $tags;
  
  public $vcpuCount;
  
  public $virtualizationType;
  
  public $vmId;
  
  public $vpcId;
  
  public $zone;

  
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
  
  public function setInstanceType($instanceType)
  {
    $this->instanceType = $instanceType;
  }
  
  public function getInstanceType()
  {
    return $this->instanceType;
  }
  
  public function setMemoryMb($memoryMb)
  {
    $this->memoryMb = $memoryMb;
  }
  
  public function getMemoryMb()
  {
    return $this->memoryMb;
  }
  
  public function setOsDescription($osDescription)
  {
    $this->osDescription = $osDescription;
  }
  
  public function getOsDescription()
  {
    return $this->osDescription;
  }
  
  public function setPowerState($powerState)
  {
    $this->powerState = $powerState;
  }
  
  public function getPowerState()
  {
    return $this->powerState;
  }
  
  public function setSecurityGroups($securityGroups)
  {
    $this->securityGroups = $securityGroups;
  }
  
  public function getSecurityGroups()
  {
    return $this->securityGroups;
  }
  
  public function setSourceDescription($sourceDescription)
  {
    $this->sourceDescription = $sourceDescription;
  }
  
  public function getSourceDescription()
  {
    return $this->sourceDescription;
  }
  
  public function setSourceId($sourceId)
  {
    $this->sourceId = $sourceId;
  }
  
  public function getSourceId()
  {
    return $this->sourceId;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setVcpuCount($vcpuCount)
  {
    $this->vcpuCount = $vcpuCount;
  }
  
  public function getVcpuCount()
  {
    return $this->vcpuCount;
  }
  
  public function setVirtualizationType($virtualizationType)
  {
    $this->virtualizationType = $virtualizationType;
  }
  
  public function getVirtualizationType()
  {
    return $this->virtualizationType;
  }
  
  public function setVmId($vmId)
  {
    $this->vmId = $vmId;
  }
  
  public function getVmId()
  {
    return $this->vmId;
  }
  
  public function setVpcId($vpcId)
  {
    $this->vpcId = $vpcId;
  }
  
  public function getVpcId()
  {
    return $this->vpcId;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(AwsVmDetails::class, 'Google_Service_VMMigrationService_AwsVmDetails');
