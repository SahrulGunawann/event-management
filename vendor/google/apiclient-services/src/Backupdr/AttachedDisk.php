<?php


namespace Google\Service\Backupdr;

class AttachedDisk extends \Google\Collection
{
  
  public const DISK_INTERFACE_DISK_INTERFACE_UNSPECIFIED = 'DISK_INTERFACE_UNSPECIFIED';
  
  public const DISK_INTERFACE_SCSI = 'SCSI';
  
  public const DISK_INTERFACE_NVME = 'NVME';
  
  public const DISK_INTERFACE_NVDIMM = 'NVDIMM';
  
  public const DISK_INTERFACE_ISCSI = 'ISCSI';
  
  public const DISK_TYPE_DEPRECATED_DISK_TYPE_UNSPECIFIED = 'DISK_TYPE_UNSPECIFIED';
  
  public const DISK_TYPE_DEPRECATED_SCRATCH = 'SCRATCH';
  
  public const DISK_TYPE_DEPRECATED_PERSISTENT = 'PERSISTENT';
  
  public const MODE_DISK_MODE_UNSPECIFIED = 'DISK_MODE_UNSPECIFIED';
  
  public const MODE_READ_WRITE = 'READ_WRITE';
  
  public const MODE_READ_ONLY = 'READ_ONLY';
  
  public const MODE_LOCKED = 'LOCKED';
  
  public const SAVED_STATE_DISK_SAVED_STATE_UNSPECIFIED = 'DISK_SAVED_STATE_UNSPECIFIED';
  
  public const SAVED_STATE_PRESERVED = 'PRESERVED';
  
  public const TYPE_DISK_TYPE_UNSPECIFIED = 'DISK_TYPE_UNSPECIFIED';
  
  public const TYPE_SCRATCH = 'SCRATCH';
  
  public const TYPE_PERSISTENT = 'PERSISTENT';
  protected $collection_key = 'license';
  
  public $autoDelete;
  
  public $boot;
  
  public $deviceName;
  protected $diskEncryptionKeyType = CustomerEncryptionKey::class;
  protected $diskEncryptionKeyDataType = '';
  
  public $diskInterface;
  
  public $diskSizeGb;
  
  public $diskType;
  
  public $diskTypeDeprecated;
  protected $guestOsFeatureType = GuestOsFeature::class;
  protected $guestOsFeatureDataType = 'array';
  
  public $index;
  protected $initializeParamsType = InitializeParams::class;
  protected $initializeParamsDataType = '';
  
  public $kind;
  
  public $license;
  
  public $mode;
  
  public $savedState;
  
  public $source;
  
  public $type;

  
  public function setAutoDelete($autoDelete)
  {
    $this->autoDelete = $autoDelete;
  }
  
  public function getAutoDelete()
  {
    return $this->autoDelete;
  }
  
  public function setBoot($boot)
  {
    $this->boot = $boot;
  }
  
  public function getBoot()
  {
    return $this->boot;
  }
  
  public function setDeviceName($deviceName)
  {
    $this->deviceName = $deviceName;
  }
  
  public function getDeviceName()
  {
    return $this->deviceName;
  }
  
  public function setDiskEncryptionKey(CustomerEncryptionKey $diskEncryptionKey)
  {
    $this->diskEncryptionKey = $diskEncryptionKey;
  }
  
  public function getDiskEncryptionKey()
  {
    return $this->diskEncryptionKey;
  }
  
  public function setDiskInterface($diskInterface)
  {
    $this->diskInterface = $diskInterface;
  }
  
  public function getDiskInterface()
  {
    return $this->diskInterface;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setDiskTypeDeprecated($diskTypeDeprecated)
  {
    $this->diskTypeDeprecated = $diskTypeDeprecated;
  }
  
  public function getDiskTypeDeprecated()
  {
    return $this->diskTypeDeprecated;
  }
  
  public function setGuestOsFeature($guestOsFeature)
  {
    $this->guestOsFeature = $guestOsFeature;
  }
  
  public function getGuestOsFeature()
  {
    return $this->guestOsFeature;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setInitializeParams(InitializeParams $initializeParams)
  {
    $this->initializeParams = $initializeParams;
  }
  
  public function getInitializeParams()
  {
    return $this->initializeParams;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLicense($license)
  {
    $this->license = $license;
  }
  
  public function getLicense()
  {
    return $this->license;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setSavedState($savedState)
  {
    $this->savedState = $savedState;
  }
  
  public function getSavedState()
  {
    return $this->savedState;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(AttachedDisk::class, 'Google_Service_Backupdr_AttachedDisk');
