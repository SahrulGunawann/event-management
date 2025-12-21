<?php


namespace Google\Service\Books;

class SeriesSeriesSeriesSubscriptionReleaseInfo extends \Google\Model
{
  
  public $cancelTime;
  protected $currentReleaseInfoType = SeriesSeriesSeriesSubscriptionReleaseInfoCurrentReleaseInfo::class;
  protected $currentReleaseInfoDataType = '';
  protected $nextReleaseInfoType = SeriesSeriesSeriesSubscriptionReleaseInfoNextReleaseInfo::class;
  protected $nextReleaseInfoDataType = '';
  
  public $seriesSubscriptionType;

  
  public function setCancelTime($cancelTime)
  {
    $this->cancelTime = $cancelTime;
  }
  
  public function getCancelTime()
  {
    return $this->cancelTime;
  }
  
  public function setCurrentReleaseInfo(SeriesSeriesSeriesSubscriptionReleaseInfoCurrentReleaseInfo $currentReleaseInfo)
  {
    $this->currentReleaseInfo = $currentReleaseInfo;
  }
  
  public function getCurrentReleaseInfo()
  {
    return $this->currentReleaseInfo;
  }
  
  public function setNextReleaseInfo(SeriesSeriesSeriesSubscriptionReleaseInfoNextReleaseInfo $nextReleaseInfo)
  {
    $this->nextReleaseInfo = $nextReleaseInfo;
  }
  
  public function getNextReleaseInfo()
  {
    return $this->nextReleaseInfo;
  }
  
  public function setSeriesSubscriptionType($seriesSubscriptionType)
  {
    $this->seriesSubscriptionType = $seriesSubscriptionType;
  }
  
  public function getSeriesSubscriptionType()
  {
    return $this->seriesSubscriptionType;
  }
}


class_alias(SeriesSeriesSeriesSubscriptionReleaseInfo::class, 'Google_Service_Books_SeriesSeriesSeriesSubscriptionReleaseInfo');
