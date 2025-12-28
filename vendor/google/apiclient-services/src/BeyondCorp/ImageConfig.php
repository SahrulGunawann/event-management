<?php


namespace Google\Service\BeyondCorp;

class ImageConfig extends \Google\Model
{
  
  public $stableImage;
  
  public $targetImage;

  
  public function setStableImage($stableImage)
  {
    $this->stableImage = $stableImage;
  }
  
  public function getStableImage()
  {
    return $this->stableImage;
  }
  
  public function setTargetImage($targetImage)
  {
    $this->targetImage = $targetImage;
  }
  
  public function getTargetImage()
  {
    return $this->targetImage;
  }
}


class_alias(ImageConfig::class, 'Google_Service_BeyondCorp_ImageConfig');
