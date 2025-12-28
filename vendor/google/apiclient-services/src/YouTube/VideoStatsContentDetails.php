<?php


namespace Google\Service\YouTube;

class VideoStatsContentDetails extends \Google\Model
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


class_alias(VideoStatsContentDetails::class, 'Google_Service_YouTube_VideoStatsContentDetails');
