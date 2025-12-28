<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1alphaImageConfig extends \Google\Model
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


class_alias(GoogleCloudBeyondcorpAppconnectorsV1alphaImageConfig::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1alphaImageConfig');
