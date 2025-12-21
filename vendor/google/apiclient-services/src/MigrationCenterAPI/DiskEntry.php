<?php


namespace Google\Service\MigrationCenterAPI;

class DiskEntry extends \Google\Model
{
  
  public const INTERFACE_TYPE_INTERFACE_TYPE_UNSPECIFIED = 'INTERFACE_TYPE_UNSPECIFIED';
  
  public const INTERFACE_TYPE_IDE = 'IDE';
  
  public const INTERFACE_TYPE_SATA = 'SATA';
  
  public const INTERFACE_TYPE_SAS = 'SAS';
  
  public const INTERFACE_TYPE_SCSI = 'SCSI';
  
  public const INTERFACE_TYPE_NVME = 'NVME';
  
  public const INTERFACE_TYPE_FC = 'FC';
  
  public const INTERFACE_TYPE_ISCSI = 'ISCSI';
  
  public $capacityBytes;
  
  public $diskLabel;
  
  public $diskLabelType;
  
  public $freeBytes;
  
  public $hwAddress;
  
  public $interfaceType;
  protected $partitionsType = DiskPartitionList::class;
  protected $partitionsDataType = '';
  protected $vmwareType = VmwareDiskConfig::class;
  protected $vmwareDataType = '';

  
  public function setCapacityBytes($capacityBytes)
  {
    $this->capacityBytes = $capacityBytes;
  }
  
  public function getCapacityBytes()
  {
    return $this->capacityBytes;
  }
  
  public function setDiskLabel($diskLabel)
  {
    $this->diskLabel = $diskLabel;
  }
  
  public function getDiskLabel()
  {
    return $this->diskLabel;
  }
  
  public function setDiskLabelType($diskLabelType)
  {
    $this->diskLabelType = $diskLabelType;
  }
  
  public function getDiskLabelType()
  {
    return $this->diskLabelType;
  }
  
  public function setFreeBytes($freeBytes)
  {
    $this->freeBytes = $freeBytes;
  }
  
  public function getFreeBytes()
  {
    return $this->freeBytes;
  }
  
  public function setHwAddress($hwAddress)
  {
    $this->hwAddress = $hwAddress;
  }
  
  public function getHwAddress()
  {
    return $this->hwAddress;
  }
  
  public function setInterfaceType($interfaceType)
  {
    $this->interfaceType = $interfaceType;
  }
  
  public function getInterfaceType()
  {
    return $this->interfaceType;
  }
  
  public function setPartitions(DiskPartitionList $partitions)
  {
    $this->partitions = $partitions;
  }
  
  public function getPartitions()
  {
    return $this->partitions;
  }
  
  public function setVmware(VmwareDiskConfig $vmware)
  {
    $this->vmware = $vmware;
  }
  
  public function getVmware()
  {
    return $this->vmware;
  }
}


class_alias(DiskEntry::class, 'Google_Service_MigrationCenterAPI_DiskEntry');
