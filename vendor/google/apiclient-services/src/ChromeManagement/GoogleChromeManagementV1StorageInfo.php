<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1StorageInfo extends \Google\Collection
{
  protected $collection_key = 'volume';
  
  public $availableDiskBytes;
  
  public $totalDiskBytes;
  protected $volumeType = GoogleChromeManagementV1StorageInfoDiskVolume::class;
  protected $volumeDataType = 'array';

  
  public function setAvailableDiskBytes($availableDiskBytes)
  {
    $this->availableDiskBytes = $availableDiskBytes;
  }
  
  public function getAvailableDiskBytes()
  {
    return $this->availableDiskBytes;
  }
  
  public function setTotalDiskBytes($totalDiskBytes)
  {
    $this->totalDiskBytes = $totalDiskBytes;
  }
  
  public function getTotalDiskBytes()
  {
    return $this->totalDiskBytes;
  }
  
  public function setVolume($volume)
  {
    $this->volume = $volume;
  }
  
  public function getVolume()
  {
    return $this->volume;
  }
}


class_alias(GoogleChromeManagementV1StorageInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1StorageInfo');
