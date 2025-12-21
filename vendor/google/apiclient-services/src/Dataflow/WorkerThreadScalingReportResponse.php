<?php


namespace Google\Service\Dataflow;

class WorkerThreadScalingReportResponse extends \Google\Model
{
  
  public $recommendedThreadCount;

  
  public function setRecommendedThreadCount($recommendedThreadCount)
  {
    $this->recommendedThreadCount = $recommendedThreadCount;
  }
  
  public function getRecommendedThreadCount()
  {
    return $this->recommendedThreadCount;
  }
}


class_alias(WorkerThreadScalingReportResponse::class, 'Google_Service_Dataflow_WorkerThreadScalingReportResponse');
