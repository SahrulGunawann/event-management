<?php


namespace Google\Service\AbusiveExperienceReport;

class SiteSummaryResponse extends \Google\Model
{
  
  public const ABUSIVE_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const ABUSIVE_STATUS_PASSING = 'PASSING';
  
  public const ABUSIVE_STATUS_FAILING = 'FAILING';
  
  public const FILTER_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const FILTER_STATUS_ON = 'ON';
  
  public const FILTER_STATUS_OFF = 'OFF';
  
  public const FILTER_STATUS_PAUSED = 'PAUSED';
  
  public const FILTER_STATUS_PENDING = 'PENDING';
  
  public $abusiveStatus;
  
  public $enforcementTime;
  
  public $filterStatus;
  
  public $lastChangeTime;
  
  public $reportUrl;
  
  public $reviewedSite;
  
  public $underReview;

  
  public function setAbusiveStatus($abusiveStatus)
  {
    $this->abusiveStatus = $abusiveStatus;
  }
  
  public function getAbusiveStatus()
  {
    return $this->abusiveStatus;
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
  
  public function setReportUrl($reportUrl)
  {
    $this->reportUrl = $reportUrl;
  }
  
  public function getReportUrl()
  {
    return $this->reportUrl;
  }
  
  public function setReviewedSite($reviewedSite)
  {
    $this->reviewedSite = $reviewedSite;
  }
  
  public function getReviewedSite()
  {
    return $this->reviewedSite;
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


class_alias(SiteSummaryResponse::class, 'Google_Service_AbusiveExperienceReport_SiteSummaryResponse');
