<?php


namespace Google\Service\Dataflow;

class Disk extends \Google\Model
{
  
  public $diskType;
  
  public $mountPoint;
  
  public $sizeGb;

  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setMountPoint($mountPoint)
  {
    $this->mountPoint = $mountPoint;
  }
  
  public function getMountPoint()
  {
    return $this->mountPoint;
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


class_alias(Disk::class, 'Google_Service_Dataflow_Disk');
