<?php


namespace Google\Service\VMMigrationService;

class PersistentDisk extends \Google\Model
{
  
  public $diskUri;
  
  public $sourceDiskNumber;

  
  public function setDiskUri($diskUri)
  {
    $this->diskUri = $diskUri;
  }
  
  public function getDiskUri()
  {
    return $this->diskUri;
  }
  
  public function setSourceDiskNumber($sourceDiskNumber)
  {
    $this->sourceDiskNumber = $sourceDiskNumber;
  }
  
  public function getSourceDiskNumber()
  {
    return $this->sourceDiskNumber;
  }
}


class_alias(PersistentDisk::class, 'Google_Service_VMMigrationService_PersistentDisk');
