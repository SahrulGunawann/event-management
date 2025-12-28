<?php


namespace Google\Service\Appengine;

class Volume extends \Google\Model
{
  
  public $name;
  
  public $sizeGb;
  
  public $volumeType;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  public function setSizeGb($sizeGb)
  {
    $this->sizeGb = $sizeGb;
  }
  public function getSizeGb()
  {
    return $this->sizeGb;
  }
  
  public function setVolumeType($volumeType)
  {
    $this->volumeType = $volumeType;
  }
  
  public function getVolumeType()
  {
    return $this->volumeType;
  }
}


class_alias(Volume::class, 'Google_Service_Appengine_Volume');
