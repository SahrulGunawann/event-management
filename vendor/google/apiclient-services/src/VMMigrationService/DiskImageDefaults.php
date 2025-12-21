<?php


namespace Google\Service\VMMigrationService;

class DiskImageDefaults extends \Google\Model
{
  
  public $sourceImage;

  
  public function setSourceImage($sourceImage)
  {
    $this->sourceImage = $sourceImage;
  }
  
  public function getSourceImage()
  {
    return $this->sourceImage;
  }
}


class_alias(DiskImageDefaults::class, 'Google_Service_VMMigrationService_DiskImageDefaults');
