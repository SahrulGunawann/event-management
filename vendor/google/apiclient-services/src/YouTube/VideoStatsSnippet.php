<?php


namespace Google\Service\YouTube;

class VideoStatsSnippet extends \Google\Model
{
  
  public $publishTime;

  
  public function setPublishTime($publishTime)
  {
    $this->publishTime = $publishTime;
  }
  
  public function getPublishTime()
  {
    return $this->publishTime;
  }
}


class_alias(VideoStatsSnippet::class, 'Google_Service_YouTube_VideoStatsSnippet');
