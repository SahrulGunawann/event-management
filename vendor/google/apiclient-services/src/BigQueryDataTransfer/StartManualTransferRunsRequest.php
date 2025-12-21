<?php


namespace Google\Service\BigQueryDataTransfer;

class StartManualTransferRunsRequest extends \Google\Model
{
  
  public $requestedRunTime;
  protected $requestedTimeRangeType = TimeRange::class;
  protected $requestedTimeRangeDataType = '';

  
  public function setRequestedRunTime($requestedRunTime)
  {
    $this->requestedRunTime = $requestedRunTime;
  }
  
  public function getRequestedRunTime()
  {
    return $this->requestedRunTime;
  }
  
  public function setRequestedTimeRange(TimeRange $requestedTimeRange)
  {
    $this->requestedTimeRange = $requestedTimeRange;
  }
  
  public function getRequestedTimeRange()
  {
    return $this->requestedTimeRange;
  }
}


class_alias(StartManualTransferRunsRequest::class, 'Google_Service_BigQueryDataTransfer_StartManualTransferRunsRequest');
