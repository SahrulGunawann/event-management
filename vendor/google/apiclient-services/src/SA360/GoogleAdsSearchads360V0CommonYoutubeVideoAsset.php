<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonYoutubeVideoAsset extends \Google\Model
{
  
  public $youtubeVideoId;
  
  public $youtubeVideoTitle;

  
  public function setYoutubeVideoId($youtubeVideoId)
  {
    $this->youtubeVideoId = $youtubeVideoId;
  }
  
  public function getYoutubeVideoId()
  {
    return $this->youtubeVideoId;
  }
  
  public function setYoutubeVideoTitle($youtubeVideoTitle)
  {
    $this->youtubeVideoTitle = $youtubeVideoTitle;
  }
  
  public function getYoutubeVideoTitle()
  {
    return $this->youtubeVideoTitle;
  }
}


class_alias(GoogleAdsSearchads360V0CommonYoutubeVideoAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonYoutubeVideoAsset');
