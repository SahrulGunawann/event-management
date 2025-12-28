<?php


namespace Google\Service\AdExperienceReport;

class SiteSummaryResponse extends \Google\Model
{
  protected $desktopSummaryType = PlatformSummary::class;
  protected $desktopSummaryDataType = '';
  protected $mobileSummaryType = PlatformSummary::class;
  protected $mobileSummaryDataType = '';
  
  public $reviewedSite;

  
  public function setDesktopSummary(PlatformSummary $desktopSummary)
  {
    $this->desktopSummary = $desktopSummary;
  }
  
  public function getDesktopSummary()
  {
    return $this->desktopSummary;
  }
  
  public function setMobileSummary(PlatformSummary $mobileSummary)
  {
    $this->mobileSummary = $mobileSummary;
  }
  
  public function getMobileSummary()
  {
    return $this->mobileSummary;
  }
  
  public function setReviewedSite($reviewedSite)
  {
    $this->reviewedSite = $reviewedSite;
  }
  
  public function getReviewedSite()
  {
    return $this->reviewedSite;
  }
}


class_alias(SiteSummaryResponse::class, 'Google_Service_AdExperienceReport_SiteSummaryResponse');
