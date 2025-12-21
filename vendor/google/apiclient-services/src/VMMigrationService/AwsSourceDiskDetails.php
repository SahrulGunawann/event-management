<?php


namespace Google\Service\VMMigrationService;

class AwsSourceDiskDetails extends \Google\Model
{
  
  public const DISK_TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const DISK_TYPE_GP2 = 'GP2';
  
  public const DISK_TYPE_GP3 = 'GP3';
  
  public const DISK_TYPE_IO1 = 'IO1';
  
  public const DISK_TYPE_IO2 = 'IO2';
  
  public const DISK_TYPE_ST1 = 'ST1';
  
  public const DISK_TYPE_SC1 = 'SC1';
  
  public const DISK_TYPE_STANDARD = 'STANDARD';
  
  public $diskType;
  
  public $sizeGib;
  
  public $tags;
  
  public $volumeId;

  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setSizeGib($sizeGib)
  {
    $this->sizeGib = $sizeGib;
  }
  
  public function getSizeGib()
  {
    return $this->sizeGib;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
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


class_alias(AwsSourceDiskDetails::class, 'Google_Service_VMMigrationService_AwsSourceDiskDetails');
