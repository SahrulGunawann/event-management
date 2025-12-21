<?php


namespace Google\Service\Batch;

class Disk extends \Google\Model
{
  
  public $diskInterface;
  
  public $image;
  
  public $sizeGb;
  
  public $snapshot;
  
  public $type;

  
  public function setDiskInterface($diskInterface)
  {
    $this->diskInterface = $diskInterface;
  }
  
  public function getDiskInterface()
  {
    return $this->diskInterface;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setSnapshot($snapshot)
  {
    $this->snapshot = $snapshot;
  }
  
  public function getSnapshot()
  {
    return $this->snapshot;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Disk::class, 'Google_Service_Batch_Disk');
