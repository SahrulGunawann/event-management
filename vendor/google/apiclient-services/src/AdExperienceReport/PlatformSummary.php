<?php


namespace Google\Service\AdExperienceReport;

class PlatformSummary extends \Google\Collection
{
  
  public const BETTER_ADS_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const BETTER_ADS_STATUS_PASSING = 'PASSING';
  
  public const BETTER_ADS_STATUS_WARNING = 'WARNING';
  
  public const BETTER_ADS_STATUS_FAILING = 'FAILING';
  
  public const FILTER_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const FILTER_STATUS_ON = 'ON';
  
  public const FILTER_STATUS_OFF = 'OFF';
  
  public const FILTER_STATUS_PAUSED = 'PAUSED';
  
  public const FILTER_STATUS_PENDING = 'PENDING';
  protected $collection_key = 'region';
  
  public $betterAdsStatus;
  
  public $enforcementTime;
  
  public $filterStatus;
  
  public $lastChangeTime;
  
  public $region;
  
  public $reportUrl;
  
  public $underReview;

  
  public function setBetterAdsStatus($betterAdsStatus)
  {
    $this->betterAdsStatus = $betterAdsStatus;
  }
  
  public function getBetterAdsStatus()
  {
    return $this->betterAdsStatus;
  }
  
  public function setEnforcementTime($enforcementTime)
  {
    $this->enforcementTime = $enforcementTime;
  }
  
  public function getEnforcementTime()
  {
    return $this->enforcementTime;
  }
  
  public function setFilterStatus($filterStatus)
  {
    $this->filterStatus = $filterStatus;
  }
  
  public function getFilterStatus()
  {
    return $this->filterStatus;
  }
  
  public function setLastChangeTime($lastChangeTime)
  {
    $this->lastChangeTime = $lastChangeTime;
  }
  
  public function getLastChangeTime()
  {
    return $this->lastChangeTime;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setReportUrl($reportUrl)
  {
    $this->reportUrl = $reportUrl;
  }
  
  public function getReportUrl()
  {
    return $this->reportUrl;
  }
  
  public function setUnderReview($underReview)
  {
    $this->underReview = $underReview;
  }
  
  public function getUnderReview()
  {
    return $this->underReview;
  }
}


class_alias(PlatformSummary::class, 'Google_Service_AdExperienceReport_PlatformSummary');
