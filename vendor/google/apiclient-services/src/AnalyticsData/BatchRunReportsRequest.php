<?php


namespace Google\Service\AnalyticsData;

class BatchRunReportsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = RunReportRequest::class;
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


class_alias(BatchRunReportsRequest::class, 'Google_Service_AnalyticsData_BatchRunReportsRequest');
