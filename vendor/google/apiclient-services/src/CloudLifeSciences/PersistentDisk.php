<?php


namespace Google\Service\CloudLifeSciences;

class PersistentDisk extends \Google\Model
{
  
  public $sizeGb;
  
  public $sourceImage;
  
  public $type;

  
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setSourceImage($sourceImage)
  {
    $this->sourceImage = $sourceImage;
  }
  
  public function getSourceImage()
  {
    return $this->sourceImage;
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


class_alias(PersistentDisk::class, 'Google_Service_CloudLifeSciences_PersistentDisk');
