<?php


namespace Google\Service\YouTube;

class VideoStatsStatistics extends \Google\Model
{
  
  public $commentCount;
  
  public $likeCount;
  
  public $viewCount;

  
  public function setCommentCount($commentCount)
  {
    $this->commentCount = $commentCount;
  }
  
  public function getCommentCount()
  {
    return $this->commentCount;
  }
  
  public function setLikeCount($likeCount)
  {
    $this->likeCount = $likeCount;
  }
  
  public function getLikeCount()
  {
    return $this->likeCount;
  }
  
  public function setViewCount($viewCount)
  {
    $this->viewCount = $viewCount;
  }
  
  public function getViewCount()
  {
    return $this->viewCount;
  }
}


class_alias(VideoStatsStatistics::class, 'Google_Service_YouTube_VideoStatsStatistics');
