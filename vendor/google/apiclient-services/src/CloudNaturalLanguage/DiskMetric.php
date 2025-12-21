<?php


namespace Google\Service\CloudNaturalLanguage;

class DiskMetric extends \Google\Model
{
  public const DISK_TYPE_UNKNOWN_DISK_TYPE = 'UNKNOWN_DISK_TYPE';
  public const DISK_TYPE_REGIONAL_SSD = 'REGIONAL_SSD';
  public const DISK_TYPE_REGIONAL_STORAGE = 'REGIONAL_STORAGE';
  public const DISK_TYPE_PD_SSD = 'PD_SSD';
  public const DISK_TYPE_PD_STANDARD = 'PD_STANDARD';
  public const DISK_TYPE_STORAGE_SNAPSHOT = 'STORAGE_SNAPSHOT';
  
  public $diskType;
  
  public $gibSec;

  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setGibSec($gibSec)
  {
    $this->gibSec = $gibSec;
  }
  
  public function getGibSec()
  {
    return $this->gibSec;
  }
}


class_alias(DiskMetric::class, 'Google_Service_CloudNaturalLanguage_DiskMetric');
