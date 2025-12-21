<?php


namespace Google\Service\YouTube;

class VideoRating extends \Google\Model
{
  public const RATING_none = 'none';
  
  public const RATING_like = 'like';
  
  public const RATING_dislike = 'dislike';
  
  public $rating;
  
  public $videoId;

  
  public function setRating($rating)
  {
    $this->rating = $rating;
  }
  
  public function getRating()
  {
    return $this->rating;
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


class_alias(VideoRating::class, 'Google_Service_YouTube_VideoRating');
