<?php


namespace Google\Service\Dataflow;

class WorkerHealthReportResponse extends \Google\Model
{
  
  public $reportInterval;

  
  public function setReportInterval($reportInterval)
  {
    $this->reportInterval = $reportInterval;
  }
  
  public function getReportInterval()
  {
    return $this->reportInterval;
  }
}


class_alias(WorkerHealthReportResponse::class, 'Google_Service_Dataflow_WorkerHealthReportResponse');
