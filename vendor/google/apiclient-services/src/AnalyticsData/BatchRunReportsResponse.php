<?php


namespace Google\Service\AnalyticsData;

class BatchRunReportsResponse extends \Google\Collection
{
  protected $collection_key = 'reports';
  
  public $kind;
  protected $reportsType = RunReportResponse::class;
  protected $reportsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setReports($reports)
  {
    $this->reports = $reports;
  }
  
  public function getReports()
  {
    return $this->reports;
  }
}


class_alias(BatchRunReportsResponse::class, 'Google_Service_AnalyticsData_BatchRunReportsResponse');
