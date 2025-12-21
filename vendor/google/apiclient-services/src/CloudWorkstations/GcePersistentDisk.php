<?php


namespace Google\Service\CloudWorkstations;

class GcePersistentDisk extends \Google\Model
{
  
  public $diskType;
  
  public $readOnly;
  
  public $sourceImage;
  
  public $sourceSnapshot;

  
  public function setDiskType($diskType)
  {
    $this->diskType = $diskType;
  }
  
  public function getDiskType()
  {
    return $this->diskType;
  }
  
  public function setReadOnly($readOnly)
  {
    $this->readOnly = $readOnly;
  }
  
  public function getReadOnly()
  {
    return $this->readOnly;
  }
  
  public function setSourceImage($sourceImage)
  {
    $this->sourceImage = $sourceImage;
  }
  
  public function getSourceImage()
  {
    return $this->sourceImage;
  }
  
  public function setSourceSnapshot($sourceSnapshot)
  {
    $this->sourceSnapshot = $sourceSnapshot;
  }
  
  public function getSourceSnapshot()
  {
    return $this->sourceSnapshot;
  }
}


class_alias(GcePersistentDisk::class, 'Google_Service_CloudWorkstations_GcePersistentDisk');
