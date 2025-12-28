<?php


namespace Google\Service\YouTube;

class ActivityContentDetailsUpload extends \Google\Model
{
  
  public $videoId;

  
  public function setVideoId($videoId)
  {
    $this->videoId = $videoId;
  }
  
  public function getVideoId()
  {
    return $this->videoId;
  }
}


class_alias(ActivityContentDetailsUpload::class, 'Google_Service_YouTube_ActivityContentDetailsUpload');
