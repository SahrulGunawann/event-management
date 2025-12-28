<?php


namespace Google\Service\VMMigrationService;

class AzureDiskDetails extends \Google\Model
{
  
  public $diskId;
  
  public $diskNumber;
  
  public $sizeGb;

  
  public function setDiskId($diskId)
  {
    $this->diskId = $diskId;
  }
  
  public function getDiskId()
  {
    return $this->diskId;
  }
  
  public function setDiskNumber($diskNumber)
  {
    $this->diskNumber = $diskNumber;
  }
  
  public function getDiskNumber()
  {
    return $this->diskNumber;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
}


class_alias(AzureDiskDetails::class, 'Google_Service_VMMigrationService_AzureDiskDetails');
