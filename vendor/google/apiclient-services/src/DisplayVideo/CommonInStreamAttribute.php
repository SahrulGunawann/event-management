<?php


namespace Google\Service\DisplayVideo;

class CommonInStreamAttribute extends \Google\Model
{
  
  public $actionButtonLabel;
  
  public $actionHeadline;
  protected $companionBannerType = ImageAsset::class;
  protected $companionBannerDataType = '';
  
  public $displayUrl;
  
  public $finalUrl;
  
  public $trackingUrl;
  protected $videoType = YoutubeVideoDetails::class;
  protected $videoDataType = '';

  
  public function setActionButtonLabel($actionButtonLabel)
  {
    $this->actionButtonLabel = $actionButtonLabel;
  }
  
  public function getActionButtonLabel()
  {
    return $this->actionButtonLabel;
  }
  
  public function setActionHeadline($actionHeadline)
  {
    $this->actionHeadline = $actionHeadline;
  }
  
  public function getActionHeadline()
  {
    return $this->actionHeadline;
  }
  
  public function setCompanionBanner(ImageAsset $companionBanner)
  {
    $this->companionBanner = $companionBanner;
  }
  
  public function getCompanionBanner()
  {
    return $this->companionBanner;
  }
  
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


class_alias(CommonInStreamAttribute::class, 'Google_Service_DisplayVideo_CommonInStreamAttribute');
