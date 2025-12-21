<?php


namespace Google\Service\AdExchangeBuyerII;

class VideoContent extends \Google\Model
{
  
  public $videoUrl;
  
  public $videoVastXml;

  
  public function setVideoUrl($videoUrl)
  {
    $this->videoUrl = $videoUrl;
  }
  
  public function getVideoUrl()
  {
    return $this->videoUrl;
  }
  
  public function setVideoVastXml($videoVastXml)
  {
    $this->videoVastXml = $videoVastXml;
  }
  
  public function getVideoVastXml()
  {
    return $this->videoVastXml;
  }
}


class_alias(VideoContent::class, 'Google_Service_AdExchangeBuyerII_VideoContent');
