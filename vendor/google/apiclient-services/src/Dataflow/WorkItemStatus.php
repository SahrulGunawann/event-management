<?php


namespace Google\Service\Dataflow;

class WorkItemStatus extends \Google\Collection
{
  protected $collection_key = 'metricUpdates';
  
  public $completed;
  protected $counterUpdatesType = CounterUpdate::class;
  protected $counterUpdatesDataType = 'array';
  protected $dynamicSourceSplitType = DynamicSourceSplit::class;
  protected $dynamicSourceSplitDataType = '';
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  protected $metricUpdatesType = MetricUpdate::class;
  protected $metricUpdatesDataType = 'array';
  protected $progressType = ApproximateProgress::class;
  protected $progressDataType = '';
  
  public $reportIndex;
  protected $reportedProgressType = ApproximateReportedProgress::class;
  protected $reportedProgressDataType = '';
  
  public $requestedLeaseDuration;
  protected $sourceForkType = SourceFork::class;
  protected $sourceForkDataType = '';
  protected $sourceOperationResponseType = SourceOperationResponse::class;
  protected $sourceOperationResponseDataType = '';
  protected $stopPositionType = Position::class;
  protected $stopPositionDataType = '';
  
  public $totalThrottlerWaitTimeSeconds;
  
  public $workItemId;

  
  public function setCompleted($completed)
  {
    $this->completed = $completed;
  }
  
  public function getCompleted()
  {
    return $this->completed;
  }
  
  public function setCounterUpdates($counterUpdates)
  {
    $this->counterUpdates = $counterUpdates;
  }
  
  public function getCounterUpdates()
  {
    return $this->counterUpdates;
  }
  
  public function setDynamicSourceSplit(DynamicSourceSplit $dynamicSourceSplit)
  {
    $this->dynamicSourceSplit = $dynamicSourceSplit;
  }
  
  public function getDynamicSourceSplit()
  {
    return $this->dynamicSourceSplit;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setMetricUpdates($metricUpdates)
  {
    $this->metricUpdates = $metricUpdates;
  }
  
  public function getMetricUpdates()
  {
    return $this->metricUpdates;
  }
  
  public function setProgress(ApproximateProgress $progress)
  {
    $this->progress = $progress;
  }
  
  public function getProgress()
  {
    return $this->progress;
  }
  
  public function setReportIndex($reportIndex)
  {
    $this->reportIndex = $reportIndex;
  }
  
  public function getReportIndex()
  {
    return $this->reportIndex;
  }
  
  public function setReportedProgress(ApproximateReportedProgress $reportedProgress)
  {
    $this->reportedProgress = $reportedProgress;
  }
  
  public function getReportedProgress()
  {
    return $this->reportedProgress;
  }
  
  public function setRequestedLeaseDuration($requestedLeaseDuration)
  {
    $this->requestedLeaseDuration = $requestedLeaseDuration;
  }
  
  public function getRequestedLeaseDuration()
  {
    return $this->requestedLeaseDuration;
  }
  
  public function setSourceFork(SourceFork $sourceFork)
  {
    $this->sourceFork = $sourceFork;
  }
  
  public function getSourceFork()
  {
    return $this->sourceFork;
  }
  
  public function setSourceOperationResponse(SourceOperationResponse $sourceOperationResponse)
  {
    $this->sourceOperationResponse = $sourceOperationResponse;
  }
  
  public function getSourceOperationResponse()
  {
    return $this->sourceOperationResponse;
  }
  
  public function setStopPosition(Position $stopPosition)
  {
    $this->stopPosition = $stopPosition;
  }
  
  public function getStopPosition()
  {
    return $this->stopPosition;
  }
  public function setTotalThrottlerWaitTimeSeconds($totalThrottlerWaitTimeSeconds)
  {
    $this->totalThrottlerWaitTimeSeconds = $totalThrottlerWaitTimeSeconds;
  }
  public function getTotalThrottlerWaitTimeSeconds()
  {
    return $this->totalThrottlerWaitTimeSeconds;
  }
  
  public function setWorkItemId($workItemId)
  {
    $this->workItemId = $workItemId;
  }
  
  public function getWorkItemId()
  {
    return $this->workItemId;
  }
}


class_alias(WorkItemStatus::class, 'Google_Service_Dataflow_WorkItemStatus');
