<?php


namespace Google\Service\CloudSearch;

class ContentReportSummary extends \Google\Model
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


class_alias(ContentReportSummary::class, 'Google_Service_CloudSearch_ContentReportSummary');
