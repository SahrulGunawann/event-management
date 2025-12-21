<?php


namespace Google\Service\VMMigrationService;

class AwsDiskDetails extends \Google\Model
{
  
  public $diskNumber;
  
  public $sizeGb;
  
  public $volumeId;

  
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
  
  public function setVolumeId($volumeId)
  {
    $this->volumeId = $volumeId;
  }
  
  public function getVolumeId()
  {
    return $this->volumeId;
  }
}


class_alias(AwsDiskDetails::class, 'Google_Service_VMMigrationService_AwsDiskDetails');
