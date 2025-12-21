<?php


namespace Google\Service\Container;

class SecondaryBootDisk extends \Google\Model
{
  
  public const MODE_MODE_UNSPECIFIED = 'MODE_UNSPECIFIED';
  
  public const MODE_CONTAINER_IMAGE_CACHE = 'CONTAINER_IMAGE_CACHE';
  
  public $diskImage;
  
  public $mode;

  
  public function setDiskImage($diskImage)
  {
    $this->diskImage = $diskImage;
  }
  
  public function getDiskImage()
  {
    return $this->diskImage;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(SecondaryBootDisk::class, 'Google_Service_Container_SecondaryBootDisk');
