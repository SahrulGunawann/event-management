<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1StorageInfoDiskVolume extends \Google\Model
{
  
  public $storageFreeBytes;
  
  public $storageTotalBytes;
  
  public $volumeId;

  
  public function setStorageFreeBytes($storageFreeBytes)
  {
    $this->storageFreeBytes = $storageFreeBytes;
  }
  
  public function getStorageFreeBytes()
  {
    return $this->storageFreeBytes;
  }
  
  public function setStorageTotalBytes($storageTotalBytes)
  {
    $this->storageTotalBytes = $storageTotalBytes;
  }
  
  public function getStorageTotalBytes()
  {
    return $this->storageTotalBytes;
  }
  
  public function setVolumeId($volumeId)
  {
    $this->volumeId = $volumeId;
  }
  
  public function getVolumeId()
  {
    return $this->volumeId;
  }
}


class_alias(GoogleChromeManagementV1StorageInfoDiskVolume::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1StorageInfoDiskVolume');
