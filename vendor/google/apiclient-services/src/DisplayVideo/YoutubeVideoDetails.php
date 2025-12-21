<?php


namespace Google\Service\DisplayVideo;

class YoutubeVideoDetails extends \Google\Model
{
  
  public const UNAVAILABLE_REASON_VIDEO_UNAVAILABLE_REASON_UNSPECIFIED = 'VIDEO_UNAVAILABLE_REASON_UNSPECIFIED';
  
  public const UNAVAILABLE_REASON_VIDEO_UNAVAILABLE_REASON_PRIVATE = 'VIDEO_UNAVAILABLE_REASON_PRIVATE';
  
  public const UNAVAILABLE_REASON_VIDEO_UNAVAILABLE_REASON_DELETED = 'VIDEO_UNAVAILABLE_REASON_DELETED';
  
  public $id;
  
  public $unavailableReason;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setUnavailableReason($unavailableReason)
  {
    $this->unavailableReason = $unavailableReason;
  }
  
  public function getUnavailableReason()
  {
    return $this->unavailableReason;
  }
}


class_alias(YoutubeVideoDetails::class, 'Google_Service_DisplayVideo_YoutubeVideoDetails');
