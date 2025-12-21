<?php


namespace Google\Service\CloudSearch;

class VideoInfo extends \Google\Model
{
  
  public $duration;

  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
}


class_alias(VideoInfo::class, 'Google_Service_CloudSearch_VideoInfo');
