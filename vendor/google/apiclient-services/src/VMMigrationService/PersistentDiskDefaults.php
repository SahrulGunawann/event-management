<?php


namespace Google\Service\VMMigrationService;

class PersistentDiskDefaults extends \Google\Model
{
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_UNSPECIFIED = 'COMPUTE_ENGINE_DISK_TYPE_UNSPECIFIED';
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_STANDARD = 'COMPUTE_ENGINE_DISK_TYPE_STANDARD';
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_SSD = 'COMPUTE_ENGINE_DISK_TYPE_SSD';
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_BALANCED = 'COMPUTE_ENGINE_DISK_TYPE_BALANCED';
  
  public const DISK_TYPE_COMPUTE_ENGINE_DISK_TYPE_HYPERDISK_BALANCED = 'COMPUTE_ENGINE_DISK_TYPE_HYPERDISK_BALANCED';
  
  public $additionalLabels;
  
  public $diskName;
  
  public $diskType;
  protected $encryptionType = Encryption::class;
  protected $encryptionDataType = '';
  
  public $sourceDiskNumber;
  protected $vmAttachmentDetailsType = VmAttachmentDetails::class;
  protected $vmAttachmentDetailsDataType = '';

  
  public function setAdditionalLabels($additionalLabels)
  {
    $this->additionalLabels = $additionalLabels;
  }
  
  public function getAdditionalLabels()
  {
    return $this->additionalLabels;
  }
  
  public function setDiskName($diskName)
  {
    $this->diskName = $diskName;
  }
  
  public function getDiskName()
  {
    return $this->diskName;
  }
  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setEncryption(Encryption $encryption)
  {
    $this->encryption = $encryption;
  }
  
  public function getEncryption()
  {
    return $this->encryption;
  }
  
  public function setSourceDiskNumber($sourceDiskNumber)
  {
    $this->sourceDiskNumber = $sourceDiskNumber;
  }
  
  public function getSourceDiskNumber()
  {
    return $this->sourceDiskNumber;
  }
  
  public function setVmAttachmentDetails(VmAttachmentDetails $vmAttachmentDetails)
  {
    $this->vmAttachmentDetails = $vmAttachmentDetails;
  }
  
  public function getVmAttachmentDetails()
  {
    return $this->vmAttachmentDetails;
  }
}


class_alias(PersistentDiskDefaults::class, 'Google_Service_VMMigrationService_PersistentDiskDefaults');
