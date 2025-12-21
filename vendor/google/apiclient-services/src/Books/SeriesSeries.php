<?php


namespace Google\Service\Books;

class SeriesSeries extends \Google\Model
{
  
  public $bannerImageUrl;
  
  public $eligibleForSubscription;
  
  public $imageUrl;
  
  public $isComplete;
  
  public $seriesFormatType;
  
  public $seriesId;
  protected $seriesSubscriptionReleaseInfoType = SeriesSeriesSeriesSubscriptionReleaseInfo::class;
  protected $seriesSubscriptionReleaseInfoDataType = '';
  
  public $seriesType;
  
  public $subscriptionId;
  
  public $title;

  
  public function setBannerImageUrl($bannerImageUrl)
  {
    $this->bannerImageUrl = $bannerImageUrl;
  }
  
  public function getBannerImageUrl()
  {
    return $this->bannerImageUrl;
  }
  
  public function setEligibleForSubscription($eligibleForSubscription)
  {
    $this->eligibleForSubscription = $eligibleForSubscription;
  }
  
  public function getEligibleForSubscription()
  {
    return $this->eligibleForSubscription;
  }
  
  public function setImageUrl($imageUrl)
  {
    $this->imageUrl = $imageUrl;
  }
  
  public function getImageUrl()
  {
    return $this->imageUrl;
  }
  
  public function setIsComplete($isComplete)
  {
    $this->isComplete = $isComplete;
  }
  
  public function getIsComplete()
  {
    return $this->isComplete;
  }
  
  public function setSeriesFormatType($seriesFormatType)
  {
    $this->seriesFormatType = $seriesFormatType;
  }
  
  public function getSeriesFormatType()
  {
    return $this->seriesFormatType;
  }
  
  public function setSeriesId($seriesId)
  {
    $this->seriesId = $seriesId;
  }
  
  public function getSeriesId()
  {
    return $this->seriesId;
  }
  
  public function setSeriesSubscriptionReleaseInfo(SeriesSeriesSeriesSubscriptionReleaseInfo $seriesSubscriptionReleaseInfo)
  {
    $this->seriesSubscriptionReleaseInfo = $seriesSubscriptionReleaseInfo;
  }
  
  public function getSeriesSubscriptionReleaseInfo()
  {
    return $this->seriesSubscriptionReleaseInfo;
  }
  
  public function setSeriesType($seriesType)
  {
    $this->seriesType = $seriesType;
  }
  
  public function getSeriesType()
  {
    return $this->seriesType;
  }
  
  public function setSubscriptionId($subscriptionId)
  {
    $this->subscriptionId = $subscriptionId;
  }
  
  public function getSubscriptionId()
  {
    return $this->subscriptionId;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(SeriesSeries::class, 'Google_Service_Books_SeriesSeries');
