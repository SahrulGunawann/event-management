<?php


namespace Google\Service\AnalyticsData;

class BatchRunPivotReportsResponse extends \Google\Collection
{
  protected $collection_key = 'pivotReports';
  
  public $kind;
  protected $pivotReportsType = RunPivotReportResponse::class;
  protected $pivotReportsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPivotReports($pivotReports)
  {
    $this->pivotReports = $pivotReports;
  }
  
  public function getPivotReports()
  {
    return $this->pivotReports;
  }
}


class_alias(BatchRunPivotReportsResponse::class, 'Google_Service_AnalyticsData_BatchRunPivotReportsResponse');
