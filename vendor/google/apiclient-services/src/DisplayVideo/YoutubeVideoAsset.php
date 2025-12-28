<?php


namespace Google\Service\DisplayVideo;

class YoutubeVideoAsset extends \Google\Model
{
  
  public $youtubeVideoId;

  
  public function setYoutubeVideoId($youtubeVideoId)
  {
    $this->youtubeVideoId = $youtubeVideoId;
  }
  
  public function getYoutubeVideoId()
  {
    return $this->youtubeVideoId;
  }
}


class_alias(YoutubeVideoAsset::class, 'Google_Service_DisplayVideo_YoutubeVideoAsset');
