<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1MemoryInfo extends \Google\Model
{
  
  public $availableRamBytes;
  protected $totalMemoryEncryptionType = GoogleChromeManagementV1TotalMemoryEncryptionInfo::class;
  protected $totalMemoryEncryptionDataType = '';
  
  public $totalRamBytes;

  
  public function setAvailableRamBytes($availableRamBytes)
  {
    $this->availableRamBytes = $availableRamBytes;
  }
  
  public function getAvailableRamBytes()
  {
    return $this->availableRamBytes;
  }
  
  public function setTotalMemoryEncryption(GoogleChromeManagementV1TotalMemoryEncryptionInfo $totalMemoryEncryption)
  {
    $this->totalMemoryEncryption = $totalMemoryEncryption;
  }
  
  public function getTotalMemoryEncryption()
  {
    return $this->totalMemoryEncryption;
  }
  
  public function setTotalRamBytes($totalRamBytes)
  {
    $this->totalRamBytes = $totalRamBytes;
  }
  
  public function getTotalRamBytes()
  {
    return $this->totalRamBytes;
  }
}


class_alias(GoogleChromeManagementV1MemoryInfo::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1MemoryInfo');
