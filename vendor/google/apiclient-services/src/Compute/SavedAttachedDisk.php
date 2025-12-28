<?php


namespace Google\Service\Compute;

class SavedAttachedDisk extends \Google\Collection
{
  public const INTERFACE_NVME = 'NVME';
  public const INTERFACE_SCSI = 'SCSI';
  
  public const MODE_READ_ONLY = 'READ_ONLY';
  
  public const MODE_READ_WRITE = 'READ_WRITE';
  public const STORAGE_BYTES_STATUS_UPDATING = 'UPDATING';
  public const STORAGE_BYTES_STATUS_UP_TO_DATE = 'UP_TO_DATE';
  public const TYPE_PERSISTENT = 'PERSISTENT';
  public const TYPE_SCRATCH = 'SCRATCH';
  protected $collection_key = 'licenses';
  
  public $autoDelete;
  
  public $boot;
  
  public $deviceName;
  protected $diskEncryptionKeyType = CustomerEncryptionKey::class;
  protected $diskEncryptionKeyDataType = '';
  
  public $diskSizeGb;
  
  public $diskType;
  protected $guestOsFeaturesType = GuestOsFeature::class;
  protected $guestOsFeaturesDataType = 'array';
  
  public $index;
  
  public $interface;
  
  public $kind;
  
  public $licenses;
  
  public $mode;
  
  public $source;
  
  public $storageBytes;
  
  public $storageBytesStatus;
  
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
  
  public function setGuestOsFeatures($guestOsFeatures)
  {
    $this->guestOsFeatures = $guestOsFeatures;
  }
  
  public function getGuestOsFeatures()
  {
    return $this->guestOsFeatures;
  }
  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setInterface($interface)
  {
    $this->interface = $interface;
  }
  
  public function getInterface()
  {
    return $this->interface;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLicenses($licenses)
  {
    $this->licenses = $licenses;
  }
  
  public function getLicenses()
  {
    return $this->licenses;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setSource($source)
  {
    $this->source = $source;
  }
  
  public function getSource()
  {
    return $this->source;
  }
  
  public function setStorageBytes($storageBytes)
  {
    $this->storageBytes = $storageBytes;
  }
  
  public function getStorageBytes()
  {
    return $this->storageBytes;
  }
  
  public function setStorageBytesStatus($storageBytesStatus)
  {
    $this->storageBytesStatus = $storageBytesStatus;
  }
  
  public function getStorageBytesStatus()
  {
    return $this->storageBytesStatus;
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


class_alias(SavedAttachedDisk::class, 'Google_Service_Compute_SavedAttachedDisk');
