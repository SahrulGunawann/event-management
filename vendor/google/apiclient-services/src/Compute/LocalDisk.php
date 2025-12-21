<?php


namespace Google\Service\Compute;

class LocalDisk extends \Google\Model
{
  
  public $diskCount;
  
  public $diskSizeGb;
  
  public $diskType;

  
  public function setDiskCount($diskCount)
  {
    $this->diskCount = $diskCount;
  }
  
  public function getDiskCount()
  {
    return $this->diskCount;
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
}


class_alias(LocalDisk::class, 'Google_Service_Compute_LocalDisk');
