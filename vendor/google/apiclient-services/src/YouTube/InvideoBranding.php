<?php


namespace Google\Service\YouTube;

class InvideoBranding extends \Google\Model
{
  
  public $imageBytes;
  
  public $imageUrl;
  protected $positionType = InvideoPosition::class;
  protected $positionDataType = '';
  
  public $targetChannelId;
  protected $timingType = InvideoTiming::class;
  protected $timingDataType = '';

  
  public function setImageBytes($imageBytes)
  {
    $this->imageBytes = $imageBytes;
  }
  
  public function getImageBytes()
  {
    return $this->imageBytes;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setPosition(InvideoPosition $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
  
  public function setTargetChannelId($targetChannelId)
  {
    $this->targetChannelId = $targetChannelId;
  }
  
  public function getTargetChannelId()
  {
    return $this->targetChannelId;
  }
  
  public function setTiming(InvideoTiming $timing)
  {
    $this->timing = $timing;
  }
  
  public function getTiming()
  {
    return $this->timing;
  }
}


class_alias(InvideoBranding::class, 'Google_Service_YouTube_InvideoBranding');
