<?php


namespace Google\Service\Dataflow;

class WorkItemServiceState extends \Google\Collection
{
  protected $collection_key = 'metricShortId';
  protected $completeWorkStatusType = Status::class;
  protected $completeWorkStatusDataType = '';
  
  public $harnessData;
  protected $hotKeyDetectionType = HotKeyDetection::class;
  protected $hotKeyDetectionDataType = '';
  
  public $leaseExpireTime;
  protected $metricShortIdType = MetricShortId::class;
  protected $metricShortIdDataType = 'array';
  
  public $nextReportIndex;
  
  public $reportStatusInterval;
  protected $splitRequestType = ApproximateSplitRequest::class;
  protected $splitRequestDataType = '';
  protected $suggestedStopPointType = ApproximateProgress::class;
  protected $suggestedStopPointDataType = '';
  protected $suggestedStopPositionType = Position::class;
  protected $suggestedStopPositionDataType = '';

  
  public function setCompleteWorkStatus(Status $completeWorkStatus)
  {
    $this->completeWorkStatus = $completeWorkStatus;
  }
  
  public function getCompleteWorkStatus()
  {
    return $this->completeWorkStatus;
  }
  
  public function setHarnessData($harnessData)
  {
    $this->harnessData = $harnessData;
  }
  
  public function getHarnessData()
  {
    return $this->harnessData;
  }
  
  public function setHotKeyDetection(HotKeyDetection $hotKeyDetection)
  {
    $this->hotKeyDetection = $hotKeyDetection;
  }
  
  public function getHotKeyDetection()
  {
    return $this->hotKeyDetection;
  }
  
  public function setLeaseExpireTime($leaseExpireTime)
  {
    $this->leaseExpireTime = $leaseExpireTime;
  }
  
  public function getLeaseExpireTime()
  {
    return $this->leaseExpireTime;
  }
  
  public function setMetricShortId($metricShortId)
  {
    $this->metricShortId = $metricShortId;
  }
  
  public function getMetricShortId()
  {
    return $this->metricShortId;
  }
  
  public function setNextReportIndex($nextReportIndex)
  {
    $this->nextReportIndex = $nextReportIndex;
  }
  
  public function getNextReportIndex()
  {
    return $this->nextReportIndex;
  }
  
  public function setReportStatusInterval($reportStatusInterval)
  {
    $this->reportStatusInterval = $reportStatusInterval;
  }
  
  public function getReportStatusInterval()
  {
    return $this->reportStatusInterval;
  }
  
  public function setSplitRequest(ApproximateSplitRequest $splitRequest)
  {
    $this->splitRequest = $splitRequest;
  }
  
  public function getSplitRequest()
  {
    return $this->splitRequest;
  }
  
  public function setSuggestedStopPoint(ApproximateProgress $suggestedStopPoint)
  {
    $this->suggestedStopPoint = $suggestedStopPoint;
  }
  
  public function getSuggestedStopPoint()
  {
    return $this->suggestedStopPoint;
  }
  
  public function setSuggestedStopPosition(Position $suggestedStopPosition)
  {
    $this->suggestedStopPosition = $suggestedStopPosition;
  }
  
  public function getSuggestedStopPosition()
  {
    return $this->suggestedStopPosition;
  }
}


class_alias(WorkItemServiceState::class, 'Google_Service_Dataflow_WorkItemServiceState');
