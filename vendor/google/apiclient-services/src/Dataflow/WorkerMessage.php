<?php


namespace Google\Service\Dataflow;

class WorkerMessage extends \Google\Model
{
  protected $dataSamplingReportType = DataSamplingReport::class;
  protected $dataSamplingReportDataType = '';
  
  public $labels;
  protected $perWorkerMetricsType = PerWorkerMetrics::class;
  protected $perWorkerMetricsDataType = '';
  protected $streamingScalingReportType = StreamingScalingReport::class;
  protected $streamingScalingReportDataType = '';
  
  public $time;
  protected $workerHealthReportType = WorkerHealthReport::class;
  protected $workerHealthReportDataType = '';
  protected $workerLifecycleEventType = WorkerLifecycleEvent::class;
  protected $workerLifecycleEventDataType = '';
  protected $workerMessageCodeType = WorkerMessageCode::class;
  protected $workerMessageCodeDataType = '';
  protected $workerMetricsType = ResourceUtilizationReport::class;
  protected $workerMetricsDataType = '';
  protected $workerShutdownNoticeType = WorkerShutdownNotice::class;
  protected $workerShutdownNoticeDataType = '';
  protected $workerThreadScalingReportType = WorkerThreadScalingReport::class;
  protected $workerThreadScalingReportDataType = '';

  
  public function setDataSamplingReport(DataSamplingReport $dataSamplingReport)
  {
    $this->dataSamplingReport = $dataSamplingReport;
  }
  
  public function getDataSamplingReport()
  {
    return $this->dataSamplingReport;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setPerWorkerMetrics(PerWorkerMetrics $perWorkerMetrics)
  {
    $this->perWorkerMetrics = $perWorkerMetrics;
  }
  
  public function getPerWorkerMetrics()
  {
    return $this->perWorkerMetrics;
  }
  
  public function setStreamingScalingReport(StreamingScalingReport $streamingScalingReport)
  {
    $this->streamingScalingReport = $streamingScalingReport;
  }
  
  public function getStreamingScalingReport()
  {
    return $this->streamingScalingReport;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
  
  public function setWorkerHealthReport(WorkerHealthReport $workerHealthReport)
  {
    $this->workerHealthReport = $workerHealthReport;
  }
  
  public function getWorkerHealthReport()
  {
    return $this->workerHealthReport;
  }
  
  public function setWorkerLifecycleEvent(WorkerLifecycleEvent $workerLifecycleEvent)
  {
    $this->workerLifecycleEvent = $workerLifecycleEvent;
  }
  
  public function getWorkerLifecycleEvent()
  {
    return $this->workerLifecycleEvent;
  }
  
  public function setWorkerMessageCode(WorkerMessageCode $workerMessageCode)
  {
    $this->workerMessageCode = $workerMessageCode;
  }
  
  public function getWorkerMessageCode()
  {
    return $this->workerMessageCode;
  }
  
  public function setWorkerMetrics(ResourceUtilizationReport $workerMetrics)
  {
    $this->workerMetrics = $workerMetrics;
  }
  
  public function getWorkerMetrics()
  {
    return $this->workerMetrics;
  }
  
  public function setWorkerShutdownNotice(WorkerShutdownNotice $workerShutdownNotice)
  {
    $this->workerShutdownNotice = $workerShutdownNotice;
  }
  
  public function getWorkerShutdownNotice()
  {
    return $this->workerShutdownNotice;
  }
  
  public function setWorkerThreadScalingReport(WorkerThreadScalingReport $workerThreadScalingReport)
  {
    $this->workerThreadScalingReport = $workerThreadScalingReport;
  }
  
  public function getWorkerThreadScalingReport()
  {
    return $this->workerThreadScalingReport;
  }
}


class_alias(WorkerMessage::class, 'Google_Service_Dataflow_WorkerMessage');
