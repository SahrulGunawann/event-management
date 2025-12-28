<?php


namespace Google\Service\Dataflow;

class WorkItem extends \Google\Collection
{
  protected $collection_key = 'packages';
  
  public $configuration;
  
  public $id;
  
  public $initialReportIndex;
  
  public $jobId;
  
  public $leaseExpireTime;
  protected $mapTaskType = MapTask::class;
  protected $mapTaskDataType = '';
  protected $packagesType = Package::class;
  protected $packagesDataType = 'array';
  
  public $projectId;
  
  public $reportStatusInterval;
  protected $seqMapTaskType = SeqMapTask::class;
  protected $seqMapTaskDataType = '';
  protected $shellTaskType = ShellTask::class;
  protected $shellTaskDataType = '';
  protected $sourceOperationTaskType = SourceOperationRequest::class;
  protected $sourceOperationTaskDataType = '';
  protected $streamingComputationTaskType = StreamingComputationTask::class;
  protected $streamingComputationTaskDataType = '';
  protected $streamingConfigTaskType = StreamingConfigTask::class;
  protected $streamingConfigTaskDataType = '';
  protected $streamingSetupTaskType = StreamingSetupTask::class;
  protected $streamingSetupTaskDataType = '';

  
  public function setConfiguration($configuration)
  {
    $this->configuration = $configuration;
  }
  
  public function getConfiguration()
  {
    return $this->configuration;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInitialReportIndex($initialReportIndex)
  {
    $this->initialReportIndex = $initialReportIndex;
  }
  
  public function getInitialReportIndex()
  {
    return $this->initialReportIndex;
  }
  
  public function setJobId($jobId)
  {
    $this->jobId = $jobId;
  }
  
  public function getJobId()
  {
    return $this->jobId;
  }
  
  public function setLeaseExpireTime($leaseExpireTime)
  {
    $this->leaseExpireTime = $leaseExpireTime;
  }
  
  public function getLeaseExpireTime()
  {
    return $this->leaseExpireTime;
  }
  
  public function setMapTask(MapTask $mapTask)
  {
    $this->mapTask = $mapTask;
  }
  
  public function getMapTask()
  {
    return $this->mapTask;
  }
  
  public function setPackages($packages)
  {
    $this->packages = $packages;
  }
  
  public function getPackages()
  {
    return $this->packages;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setReportStatusInterval($reportStatusInterval)
  {
    $this->reportStatusInterval = $reportStatusInterval;
  }
  
  public function getReportStatusInterval()
  {
    return $this->reportStatusInterval;
  }
  
  public function setSeqMapTask(SeqMapTask $seqMapTask)
  {
    $this->seqMapTask = $seqMapTask;
  }
  
  public function getSeqMapTask()
  {
    return $this->seqMapTask;
  }
  
  public function setShellTask(ShellTask $shellTask)
  {
    $this->shellTask = $shellTask;
  }
  
  public function getShellTask()
  {
    return $this->shellTask;
  }
  
  public function setSourceOperationTask(SourceOperationRequest $sourceOperationTask)
  {
    $this->sourceOperationTask = $sourceOperationTask;
  }
  
  public function getSourceOperationTask()
  {
    return $this->sourceOperationTask;
  }
  
  public function setStreamingComputationTask(StreamingComputationTask $streamingComputationTask)
  {
    $this->streamingComputationTask = $streamingComputationTask;
  }
  
  public function getStreamingComputationTask()
  {
    return $this->streamingComputationTask;
  }
  
  public function setStreamingConfigTask(StreamingConfigTask $streamingConfigTask)
  {
    $this->streamingConfigTask = $streamingConfigTask;
  }
  
  public function getStreamingConfigTask()
  {
    return $this->streamingConfigTask;
  }
  
  public function setStreamingSetupTask(StreamingSetupTask $streamingSetupTask)
  {
    $this->streamingSetupTask = $streamingSetupTask;
  }
  
  public function getStreamingSetupTask()
  {
    return $this->streamingSetupTask;
  }
}


class_alias(WorkItem::class, 'Google_Service_Dataflow_WorkItem');
