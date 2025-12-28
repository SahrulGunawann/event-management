<?php


namespace Google\Service\DisplayVideo;

class AudioVideoOffset extends \Google\Model
{
  
  public $percentage;
  
  public $seconds;

  
  public function setPercentage($percentage)
  {
    $this->percentage = $percentage;
  }
  
  public function getPercentage()
  {
    return $this->percentage;
  }
  
  public function setSeconds($seconds)
  {
    $this->seconds = $seconds;
  }
  
  public function getSeconds()
  {
    return $this->seconds;
  }
}


class_alias(AudioVideoOffset::class, 'Google_Service_DisplayVideo_AudioVideoOffset');
