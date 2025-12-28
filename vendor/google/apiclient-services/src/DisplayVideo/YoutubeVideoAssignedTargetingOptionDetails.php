<?php


namespace Google\Service\DisplayVideo;

class YoutubeVideoAssignedTargetingOptionDetails extends \Google\Model
{
  
  public $negative;
  
  public $videoId;

  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
  }
  
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  
  public function getVideoId()
  {
    return $this->videoId;
  }
}


class_alias(YoutubeVideoAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_YoutubeVideoAssignedTargetingOptionDetails');
