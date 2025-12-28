<?php


namespace Google\Service\DisplayVideo;

class VideoPlayerSizeAssignedTargetingOptionDetails extends \Google\Model
{
  
  public const VIDEO_PLAYER_SIZE_VIDEO_PLAYER_SIZE_UNSPECIFIED = 'VIDEO_PLAYER_SIZE_UNSPECIFIED';
  
  public const VIDEO_PLAYER_SIZE_VIDEO_PLAYER_SIZE_SMALL = 'VIDEO_PLAYER_SIZE_SMALL';
  
  public const VIDEO_PLAYER_SIZE_VIDEO_PLAYER_SIZE_LARGE = 'VIDEO_PLAYER_SIZE_LARGE';
  
  public const VIDEO_PLAYER_SIZE_VIDEO_PLAYER_SIZE_HD = 'VIDEO_PLAYER_SIZE_HD';
  
  public const VIDEO_PLAYER_SIZE_VIDEO_PLAYER_SIZE_UNKNOWN = 'VIDEO_PLAYER_SIZE_UNKNOWN';
  
  public $videoPlayerSize;

  
  public function setVideoPlayerSize($videoPlayerSize)
  {
    $this->videoPlayerSize = $videoPlayerSize;
  }
  
  public function getVideoPlayerSize()
  {
    return $this->videoPlayerSize;
  }
}


class_alias(VideoPlayerSizeAssignedTargetingOptionDetails::class, 'Google_Service_DisplayVideo_VideoPlayerSizeAssignedTargetingOptionDetails');
