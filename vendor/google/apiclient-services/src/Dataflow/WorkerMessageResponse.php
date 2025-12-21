<?php


namespace Google\Service\Dataflow;

class WorkerMessageResponse extends \Google\Model
{
  protected $streamingScalingReportResponseType = StreamingScalingReportResponse::class;
  protected $streamingScalingReportResponseDataType = '';
  protected $workerHealthReportResponseType = WorkerHealthReportResponse::class;
  protected $workerHealthReportResponseDataType = '';
  protected $workerMetricsResponseType = ResourceUtilizationReportResponse::class;
  protected $workerMetricsResponseDataType = '';
  protected $workerShutdownNoticeResponseType = WorkerShutdownNoticeResponse::class;
  protected $workerShutdownNoticeResponseDataType = '';
  protected $workerThreadScalingReportResponseType = WorkerThreadScalingReportResponse::class;
  protected $workerThreadScalingReportResponseDataType = '';

  
  public function setStreamingScalingReportResponse(StreamingScalingReportResponse $streamingScalingReportResponse)
  {
    $this->streamingScalingReportResponse = $streamingScalingReportResponse;
  }
  
  public function getStreamingScalingReportResponse()
  {
    return $this->streamingScalingReportResponse;
  }
  
  public function setWorkerHealthReportResponse(WorkerHealthReportResponse $workerHealthReportResponse)
  {
    $this->workerHealthReportResponse = $workerHealthReportResponse;
  }
  
  public function getWorkerHealthReportResponse()
  {
    return $this->workerHealthReportResponse;
  }
  
  public function setWorkerMetricsResponse(ResourceUtilizationReportResponse $workerMetricsResponse)
  {
    $this->workerMetricsResponse = $workerMetricsResponse;
  }
  
  public function getWorkerMetricsResponse()
  {
    return $this->workerMetricsResponse;
  }
  
  public function setWorkerShutdownNoticeResponse(WorkerShutdownNoticeResponse $workerShutdownNoticeResponse)
  {
    $this->workerShutdownNoticeResponse = $workerShutdownNoticeResponse;
  }
  
  public function getWorkerShutdownNoticeResponse()
  {
    return $this->workerShutdownNoticeResponse;
  }
  
  public function setWorkerThreadScalingReportResponse(WorkerThreadScalingReportResponse $workerThreadScalingReportResponse)
  {
    $this->workerThreadScalingReportResponse = $workerThreadScalingReportResponse;
  }
  
  public function getWorkerThreadScalingReportResponse()
  {
    return $this->workerThreadScalingReportResponse;
  }
}


class_alias(WorkerMessageResponse::class, 'Google_Service_Dataflow_WorkerMessageResponse');
