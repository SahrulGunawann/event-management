<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteMessageContentReportSummary extends \Google\Model
{
  
  public $numberReports;
  
  public $numberReportsAllRevisions;

  
  public function setNumberReports($numberReports)
  {
    $this->numberReports = $numberReports;
  }
  
  public function getNumberReports()
  {
    return $this->numberReports;
  }
  
  public function setNumberReportsAllRevisions($numberReportsAllRevisions)
  {
    $this->numberReportsAllRevisions = $numberReportsAllRevisions;
  }
  
  public function getNumberReportsAllRevisions()
  {
    return $this->numberReportsAllRevisions;
  }
}


class_alias(AppsDynamiteMessageContentReportSummary::class, 'Google_Service_CloudSearch_AppsDynamiteMessageContentReportSummary');
