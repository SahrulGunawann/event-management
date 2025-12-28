<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ModelDeploymentMonitoringJob extends \Google\Collection
{
  
  public const SCHEDULE_STATE_MONITORING_SCHEDULE_STATE_UNSPECIFIED = 'MONITORING_SCHEDULE_STATE_UNSPECIFIED';
  
  public const SCHEDULE_STATE_PENDING = 'PENDING';
  
  public const SCHEDULE_STATE_OFFLINE = 'OFFLINE';
  
  public const SCHEDULE_STATE_RUNNING = 'RUNNING';
  
  public const STATE_JOB_STATE_UNSPECIFIED = 'JOB_STATE_UNSPECIFIED';
  
  public const STATE_JOB_STATE_QUEUED = 'JOB_STATE_QUEUED';
  
  public const STATE_JOB_STATE_PENDING = 'JOB_STATE_PENDING';
  
  public const STATE_JOB_STATE_RUNNING = 'JOB_STATE_RUNNING';
  
  public const STATE_JOB_STATE_SUCCEEDED = 'JOB_STATE_SUCCEEDED';
  
  public const STATE_JOB_STATE_FAILED = 'JOB_STATE_FAILED';
  
  public const STATE_JOB_STATE_CANCELLING = 'JOB_STATE_CANCELLING';
  
  public const STATE_JOB_STATE_CANCELLED = 'JOB_STATE_CANCELLED';
  
  public const STATE_JOB_STATE_PAUSED = 'JOB_STATE_PAUSED';
  
  public const STATE_JOB_STATE_EXPIRED = 'JOB_STATE_EXPIRED';
  
  public const STATE_JOB_STATE_UPDATING = 'JOB_STATE_UPDATING';
  
  public const STATE_JOB_STATE_PARTIALLY_SUCCEEDED = 'JOB_STATE_PARTIALLY_SUCCEEDED';
  protected $collection_key = 'modelDeploymentMonitoringObjectiveConfigs';
  
  public $analysisInstanceSchemaUri;
  protected $bigqueryTablesType = GoogleCloudAiplatformV1ModelDeploymentMonitoringBigQueryTable::class;
  protected $bigqueryTablesDataType = 'array';
  
  public $createTime;
  
  public $displayName;
  
  public $enableMonitoringPipelineLogs;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $endpoint;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $labels;
  protected $latestMonitoringPipelineMetadataType = GoogleCloudAiplatformV1ModelDeploymentMonitoringJobLatestMonitoringPipelineMetadata::class;
  protected $latestMonitoringPipelineMetadataDataType = '';
  
  public $logTtl;
  protected $loggingSamplingStrategyType = GoogleCloudAiplatformV1SamplingStrategy::class;
  protected $loggingSamplingStrategyDataType = '';
  protected $modelDeploymentMonitoringObjectiveConfigsType = GoogleCloudAiplatformV1ModelDeploymentMonitoringObjectiveConfig::class;
  protected $modelDeploymentMonitoringObjectiveConfigsDataType = 'array';
  protected $modelDeploymentMonitoringScheduleConfigType = GoogleCloudAiplatformV1ModelDeploymentMonitoringScheduleConfig::class;
  protected $modelDeploymentMonitoringScheduleConfigDataType = '';
  protected $modelMonitoringAlertConfigType = GoogleCloudAiplatformV1ModelMonitoringAlertConfig::class;
  protected $modelMonitoringAlertConfigDataType = '';
  
  public $name;
  
  public $nextScheduleTime;
  
  public $predictInstanceSchemaUri;
  
  public $samplePredictInstance;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $scheduleState;
  
  public $state;
  protected $statsAnomaliesBaseDirectoryType = GoogleCloudAiplatformV1GcsDestination::class;
  protected $statsAnomaliesBaseDirectoryDataType = '';
  
  public $updateTime;

  
  public function setAnalysisInstanceSchemaUri($analysisInstanceSchemaUri)
  {
    $this->analysisInstanceSchemaUri = $analysisInstanceSchemaUri;
  }
  
  public function getAnalysisInstanceSchemaUri()
  {
    return $this->analysisInstanceSchemaUri;
  }
  
  public function setBigqueryTables($bigqueryTables)
  {
    $this->bigqueryTables = $bigqueryTables;
  }
  
  public function getBigqueryTables()
  {
    return $this->bigqueryTables;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnableMonitoringPipelineLogs($enableMonitoringPipelineLogs)
  {
    $this->enableMonitoringPipelineLogs = $enableMonitoringPipelineLogs;
  }
  
  public function getEnableMonitoringPipelineLogs()
  {
    return $this->enableMonitoringPipelineLogs;
  }
  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLatestMonitoringPipelineMetadata(GoogleCloudAiplatformV1ModelDeploymentMonitoringJobLatestMonitoringPipelineMetadata $latestMonitoringPipelineMetadata)
  {
    $this->latestMonitoringPipelineMetadata = $latestMonitoringPipelineMetadata;
  }
  
  public function getLatestMonitoringPipelineMetadata()
  {
    return $this->latestMonitoringPipelineMetadata;
  }
  
  public function setLogTtl($logTtl)
  {
    $this->logTtl = $logTtl;
  }
  
  public function getLogTtl()
  {
    return $this->logTtl;
  }
  
  public function setLoggingSamplingStrategy(GoogleCloudAiplatformV1SamplingStrategy $loggingSamplingStrategy)
  {
    $this->loggingSamplingStrategy = $loggingSamplingStrategy;
  }
  
  public function getLoggingSamplingStrategy()
  {
    return $this->loggingSamplingStrategy;
  }
  
  public function setModelDeploymentMonitoringObjectiveConfigs($modelDeploymentMonitoringObjectiveConfigs)
  {
    $this->modelDeploymentMonitoringObjectiveConfigs = $modelDeploymentMonitoringObjectiveConfigs;
  }
  
  public function getModelDeploymentMonitoringObjectiveConfigs()
  {
    return $this->modelDeploymentMonitoringObjectiveConfigs;
  }
  
  public function setModelDeploymentMonitoringScheduleConfig(GoogleCloudAiplatformV1ModelDeploymentMonitoringScheduleConfig $modelDeploymentMonitoringScheduleConfig)
  {
    $this->modelDeploymentMonitoringScheduleConfig = $modelDeploymentMonitoringScheduleConfig;
  }
  
  public function getModelDeploymentMonitoringScheduleConfig()
  {
    return $this->modelDeploymentMonitoringScheduleConfig;
  }
  
  public function setModelMonitoringAlertConfig(GoogleCloudAiplatformV1ModelMonitoringAlertConfig $modelMonitoringAlertConfig)
  {
    $this->modelMonitoringAlertConfig = $modelMonitoringAlertConfig;
  }
  
  public function getModelMonitoringAlertConfig()
  {
    return $this->modelMonitoringAlertConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNextScheduleTime($nextScheduleTime)
  {
    $this->nextScheduleTime = $nextScheduleTime;
  }
  
  public function getNextScheduleTime()
  {
    return $this->nextScheduleTime;
  }
  
  public function setPredictInstanceSchemaUri($predictInstanceSchemaUri)
  {
    $this->predictInstanceSchemaUri = $predictInstanceSchemaUri;
  }
  
  public function getPredictInstanceSchemaUri()
  {
    return $this->predictInstanceSchemaUri;
  }
  
  public function setSamplePredictInstance($samplePredictInstance)
  {
    $this->samplePredictInstance = $samplePredictInstance;
  }
  
  public function getSamplePredictInstance()
  {
    return $this->samplePredictInstance;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setScheduleState($scheduleState)
  {
    $this->scheduleState = $scheduleState;
  }
  
  public function getScheduleState()
  {
    return $this->scheduleState;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStatsAnomaliesBaseDirectory(GoogleCloudAiplatformV1GcsDestination $statsAnomaliesBaseDirectory)
  {
    $this->statsAnomaliesBaseDirectory = $statsAnomaliesBaseDirectory;
  }
  
  public function getStatsAnomaliesBaseDirectory()
  {
    return $this->statsAnomaliesBaseDirectory;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudAiplatformV1ModelDeploymentMonitoringJob::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ModelDeploymentMonitoringJob');
