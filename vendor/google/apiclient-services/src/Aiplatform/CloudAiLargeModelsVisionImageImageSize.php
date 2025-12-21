<?php


namespace Google\Service\Aiplatform;

class CloudAiLargeModelsVisionImageImageSize extends \Google\Model
{
  
  public $channels;
  
  public $height;
  
  public $width;

  
  public function setChannels($channels)
  {
    $this->channels = $channels;
  }
  
  public function getChannels()
  {
    return $this->channels;
  }
  
  public function setHeight($height)
  {
    $this->height = $height;
  }
  
  public function getHeight()
  {
    return $this->height;
  }
  
  public function setWidth($width)
  {
    $this->width = $width;
  }
  
  public function getWidth()
  {
    return $this->width;
  }
}


class_alias(CloudAiLargeModelsVisionImageImageSize::class, 'Google_Service_Aiplatform_CloudAiLargeModelsVisionImageImageSize');
