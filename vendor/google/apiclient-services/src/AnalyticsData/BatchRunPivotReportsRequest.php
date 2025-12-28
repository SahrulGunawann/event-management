<?php


namespace Google\Service\AnalyticsData;

class BatchRunPivotReportsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = RunPivotReportRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(BatchRunPivotReportsRequest::class, 'Google_Service_AnalyticsData_BatchRunPivotReportsRequest');
