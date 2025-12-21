<?php


namespace Google\Service\Dataproc;

class SparkWrapperObject extends \Google\Model
{
  protected $appSummaryType = AppSummary::class;
  protected $appSummaryDataType = '';
  protected $applicationEnvironmentInfoType = ApplicationEnvironmentInfo::class;
  protected $applicationEnvironmentInfoDataType = '';
  
  public $applicationId;
  protected $applicationInfoType = ApplicationInfo::class;
  protected $applicationInfoDataType = '';
  
  public $eventTimestamp;
  protected $executorStageSummaryType = ExecutorStageSummary::class;
  protected $executorStageSummaryDataType = '';
  protected $executorSummaryType = ExecutorSummary::class;
  protected $executorSummaryDataType = '';
  protected $jobDataType = JobData::class;
  protected $jobDataDataType = '';
  protected $nativeBuildInfoUiDataType = NativeBuildInfoUiData::class;
  protected $nativeBuildInfoUiDataDataType = '';
  protected $nativeSqlExecutionUiDataType = NativeSqlExecutionUiData::class;
  protected $nativeSqlExecutionUiDataDataType = '';
  protected $poolDataType = PoolData::class;
  protected $poolDataDataType = '';
  protected $processSummaryType = ProcessSummary::class;
  protected $processSummaryDataType = '';
  protected $rddOperationGraphType = RddOperationGraph::class;
  protected $rddOperationGraphDataType = '';
  protected $rddStorageInfoType = RddStorageInfo::class;
  protected $rddStorageInfoDataType = '';
  protected $resourceProfileInfoType = ResourceProfileInfo::class;
  protected $resourceProfileInfoDataType = '';
  protected $sparkPlanGraphType = SparkPlanGraph::class;
  protected $sparkPlanGraphDataType = '';
  protected $speculationStageSummaryType = SpeculationStageSummary::class;
  protected $speculationStageSummaryDataType = '';
  protected $sqlExecutionUiDataType = SqlExecutionUiData::class;
  protected $sqlExecutionUiDataDataType = '';
  protected $stageDataType = StageData::class;
  protected $stageDataDataType = '';
  protected $streamBlockDataType = StreamBlockData::class;
  protected $streamBlockDataDataType = '';
  protected $streamingQueryDataType = StreamingQueryData::class;
  protected $streamingQueryDataDataType = '';
  protected $streamingQueryProgressType = StreamingQueryProgress::class;
  protected $streamingQueryProgressDataType = '';
  protected $taskDataType = TaskData::class;
  protected $taskDataDataType = '';

  
  public function setAppSummary(AppSummary $appSummary)
  {
    $this->appSummary = $appSummary;
  }
  
  public function getAppSummary()
  {
    return $this->appSummary;
  }
  
  public function setApplicationEnvironmentInfo(ApplicationEnvironmentInfo $applicationEnvironmentInfo)
  {
    $this->applicationEnvironmentInfo = $applicationEnvironmentInfo;
  }
  
  public function getApplicationEnvironmentInfo()
  {
    return $this->applicationEnvironmentInfo;
  }
  
  public function setApplicationId($applicationId)
  {
    $this->applicationId = $applicationId;
  }
  
  public function getApplicationId()
  {
    return $this->applicationId;
  }
  
  public function setApplicationInfo(ApplicationInfo $applicationInfo)
  {
    $this->applicationInfo = $applicationInfo;
  }
  
  public function getApplicationInfo()
  {
    return $this->applicationInfo;
  }
  
  public function setEventTimestamp($eventTimestamp)
  {
    $this->eventTimestamp = $eventTimestamp;
  }
  
  public function getEventTimestamp()
  {
    return $this->eventTimestamp;
  }
  
  public function setExecutorStageSummary(ExecutorStageSummary $executorStageSummary)
  {
    $this->executorStageSummary = $executorStageSummary;
  }
  
  public function getExecutorStageSummary()
  {
    return $this->executorStageSummary;
  }
  
  public function setExecutorSummary(ExecutorSummary $executorSummary)
  {
    $this->executorSummary = $executorSummary;
  }
  
  public function getExecutorSummary()
  {
    return $this->executorSummary;
  }
  
  public function setJobData(JobData $jobData)
  {
    $this->jobData = $jobData;
  }
  
  public function getJobData()
  {
    return $this->jobData;
  }
  
  public function setNativeBuildInfoUiData(NativeBuildInfoUiData $nativeBuildInfoUiData)
  {
    $this->nativeBuildInfoUiData = $nativeBuildInfoUiData;
  }
  
  public function getNativeBuildInfoUiData()
  {
    return $this->nativeBuildInfoUiData;
  }
  
  public function setNativeSqlExecutionUiData(NativeSqlExecutionUiData $nativeSqlExecutionUiData)
  {
    $this->nativeSqlExecutionUiData = $nativeSqlExecutionUiData;
  }
  
  public function getNativeSqlExecutionUiData()
  {
    return $this->nativeSqlExecutionUiData;
  }
  
  public function setPoolData(PoolData $poolData)
  {
    $this->poolData = $poolData;
  }
  
  public function getPoolData()
  {
    return $this->poolData;
  }
  
  public function setProcessSummary(ProcessSummary $processSummary)
  {
    $this->processSummary = $processSummary;
  }
  
  public function getProcessSummary()
  {
    return $this->processSummary;
  }
  
  public function setRddOperationGraph(RddOperationGraph $rddOperationGraph)
  {
    $this->rddOperationGraph = $rddOperationGraph;
  }
  
  public function getRddOperationGraph()
  {
    return $this->rddOperationGraph;
  }
  
  public function setRddStorageInfo(RddStorageInfo $rddStorageInfo)
  {
    $this->rddStorageInfo = $rddStorageInfo;
  }
  
  public function getRddStorageInfo()
  {
    return $this->rddStorageInfo;
  }
  
  public function setResourceProfileInfo(ResourceProfileInfo $resourceProfileInfo)
  {
    $this->resourceProfileInfo = $resourceProfileInfo;
  }
  
  public function getResourceProfileInfo()
  {
    return $this->resourceProfileInfo;
  }
  
  public function setSparkPlanGraph(SparkPlanGraph $sparkPlanGraph)
  {
    $this->sparkPlanGraph = $sparkPlanGraph;
  }
  
  public function getSparkPlanGraph()
  {
    return $this->sparkPlanGraph;
  }
  
  public function setSpeculationStageSummary(SpeculationStageSummary $speculationStageSummary)
  {
    $this->speculationStageSummary = $speculationStageSummary;
  }
  
  public function getSpeculationStageSummary()
  {
    return $this->speculationStageSummary;
  }
  
  public function setSqlExecutionUiData(SqlExecutionUiData $sqlExecutionUiData)
  {
    $this->sqlExecutionUiData = $sqlExecutionUiData;
  }
  
  public function getSqlExecutionUiData()
  {
    return $this->sqlExecutionUiData;
  }
  
  public function setStageData(StageData $stageData)
  {
    $this->stageData = $stageData;
  }
  
  public function getStageData()
  {
    return $this->stageData;
  }
  
  public function setStreamBlockData(StreamBlockData $streamBlockData)
  {
    $this->streamBlockData = $streamBlockData;
  }
  
  public function getStreamBlockData()
  {
    return $this->streamBlockData;
  }
  
  public function setStreamingQueryData(StreamingQueryData $streamingQueryData)
  {
    $this->streamingQueryData = $streamingQueryData;
  }
  
  public function getStreamingQueryData()
  {
    return $this->streamingQueryData;
  }
  
  public function setStreamingQueryProgress(StreamingQueryProgress $streamingQueryProgress)
  {
    $this->streamingQueryProgress = $streamingQueryProgress;
  }
  
  public function getStreamingQueryProgress()
  {
    return $this->streamingQueryProgress;
  }
  
  public function setTaskData(TaskData $taskData)
  {
    $this->taskData = $taskData;
  }
  
  public function getTaskData()
  {
    return $this->taskData;
  }
}


class_alias(SparkWrapperObject::class, 'Google_Service_Dataproc_SparkWrapperObject');
