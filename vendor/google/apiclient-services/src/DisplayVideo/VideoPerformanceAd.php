<?php


namespace Google\Service\DisplayVideo;

class VideoPerformanceAd extends \Google\Collection
{
  protected $collection_key = 'videos';
  
  public $actionButtonLabels;
  protected $companionBannersType = ImageAsset::class;
  protected $companionBannersDataType = 'array';
  
  public $customParameters;
  
  public $descriptions;
  
  public $displayUrlBreadcrumb1;
  
  public $displayUrlBreadcrumb2;
  
  public $domain;
  
  public $finalUrl;
  
  public $headlines;
  
  public $longHeadlines;
  
  public $trackingUrl;
  protected $videosType = YoutubeVideoDetails::class;
  protected $videosDataType = 'array';

  
  public function setActionButtonLabels($actionButtonLabels)
  {
    $this->actionButtonLabels = $actionButtonLabels;
  }
  
  public function getActionButtonLabels()
  {
    return $this->actionButtonLabels;
  }
  
  public function setCompanionBanners($companionBanners)
  {
    $this->companionBanners = $companionBanners;
  }
  
  public function getCompanionBanners()
  {
    return $this->companionBanners;
  }
  
  public function setCustomParameters($customParameters)
  {
    $this->customParameters = $customParameters;
  }
  
  public function getCustomParameters()
  {
    return $this->customParameters;
  }
  
  public function setDescriptions($descriptions)
  {
    $this->descriptions = $descriptions;
  }
  
  public function getDescriptions()
  {
    return $this->descriptions;
  }
  
  public function setDisplayUrlBreadcrumb1($displayUrlBreadcrumb1)
  {
    $this->displayUrlBreadcrumb1 = $displayUrlBreadcrumb1;
  }
  
  public function getDisplayUrlBreadcrumb1()
  {
    return $this->displayUrlBreadcrumb1;
  }
  
  public function setDisplayUrlBreadcrumb2($displayUrlBreadcrumb2)
  {
    $this->displayUrlBreadcrumb2 = $displayUrlBreadcrumb2;
  }
  
  public function getDisplayUrlBreadcrumb2()
  {
    return $this->displayUrlBreadcrumb2;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setFinalUrl($finalUrl)
  {
    $this->finalUrl = $finalUrl;
  }
  
  public function getFinalUrl()
  {
    return $this->finalUrl;
  }
  
  public function setHeadlines($headlines)
  {
    $this->headlines = $headlines;
  }
  
  public function getHeadlines()
  {
    return $this->headlines;
  }
  
  public function setLongHeadlines($longHeadlines)
  {
    $this->longHeadlines = $longHeadlines;
  }
  
  public function getLongHeadlines()
  {
    return $this->longHeadlines;
  }
  
  public function setTrackingUrl($trackingUrl)
  {
    $this->trackingUrl = $trackingUrl;
  }
  
  public function getTrackingUrl()
  {
    return $this->trackingUrl;
  }
  
  public function setVideos($videos)
  {
    $this->videos = $videos;
  }
  
  public function getVideos()
  {
    return $this->videos;
  }
}


class_alias(VideoPerformanceAd::class, 'Google_Service_DisplayVideo_VideoPerformanceAd');
