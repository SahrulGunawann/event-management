<?php


namespace Google\Service\YouTube;

class VideoAgeGating extends \Google\Model
{
  public const VIDEO_GAME_RATING_anyone = 'anyone';
  public const VIDEO_GAME_RATING_m15Plus = 'm15Plus';
  public const VIDEO_GAME_RATING_m16Plus = 'm16Plus';
  public const VIDEO_GAME_RATING_m17Plus = 'm17Plus';
  
  public $alcoholContent;
  
  public $restricted;
  
  public $videoGameRating;

  
  public function setAlcoholContent($alcoholContent)
  {
    $this->alcoholContent = $alcoholContent;
  }
  
  public function getAlcoholContent()
  {
    return $this->alcoholContent;
  }
  
  public function setRestricted($restricted)
  {
    $this->restricted = $restricted;
  }
  
  public function getRestricted()
  {
    return $this->restricted;
  }
  
  public function setVideoGameRating($videoGameRating)
  {
    $this->videoGameRating = $videoGameRating;
  }
  
  public function getVideoGameRating()
  {
    return $this->videoGameRating;
  }
}


class_alias(VideoAgeGating::class, 'Google_Service_YouTube_VideoAgeGating');
