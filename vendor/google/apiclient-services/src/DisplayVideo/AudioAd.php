<?php


namespace Google\Service\DisplayVideo;

class AudioAd extends \Google\Model
{
  
  public $displayUrl;
  
  public $finalUrl;
  
  public $trackingUrl;
  protected $videoType = YoutubeVideoDetails::class;
  protected $videoDataType = '';

  
  public function setDisplayUrl($displayUrl)
  {
    $this->displayUrl = $displayUrl;
  }
  
  public function getDisplayUrl()
  {
    return $this->displayUrl;
  }
  
  public function setFinalUrl($finalUrl)
  {
    $this->finalUrl = $finalUrl;
  }
  
  public function getFinalUrl()
  {
    return $this->finalUrl;
  }
  
  public function setTrackingUrl($trackingUrl)
  {
    $this->trackingUrl = $trackingUrl;
  }
  
  public function getTrackingUrl()
  {
    return $this->trackingUrl;
  }
  
  public function setVideo(YoutubeVideoDetails $video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
}


class_alias(AudioAd::class, 'Google_Service_DisplayVideo_AudioAd');
