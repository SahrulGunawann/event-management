<?php


namespace Google\Service\Dfareporting;

class VideoOffset extends \Google\Model
{
  
  public $offsetPercentage;
  
  public $offsetSeconds;

  
  public function setOffsetPercentage($offsetPercentage)
  {
    $this->offsetPercentage = $offsetPercentage;
  }
  
  public function getOffsetPercentage()
  {
    return $this->offsetPercentage;
  }
  
  public function setOffsetSeconds($offsetSeconds)
  {
    $this->offsetSeconds = $offsetSeconds;
  }
  
  public function getOffsetSeconds()
  {
    return $this->offsetSeconds;
  }
}


class_alias(VideoOffset::class, 'Google_Service_Dfareporting_VideoOffset');
