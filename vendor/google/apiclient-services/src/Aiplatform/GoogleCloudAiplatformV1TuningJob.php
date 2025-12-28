<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TuningJob extends \Google\Model
{
  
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
  
  public $baseModel;
  
  public $createTime;
  
  public $description;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $endTime;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $experiment;
  
  public $labels;
  
  public $name;
  protected $preTunedModelType = GoogleCloudAiplatformV1PreTunedModel::class;
  protected $preTunedModelDataType = '';
  protected $preferenceOptimizationSpecType = GoogleCloudAiplatformV1PreferenceOptimizationSpec::class;
  protected $preferenceOptimizationSpecDataType = '';
  
  public $serviceAccount;
  
  public $startTime;
  
  public $state;
  protected $supervisedTuningSpecType = GoogleCloudAiplatformV1SupervisedTuningSpec::class;
  protected $supervisedTuningSpecDataType = '';
  protected $tunedModelType = GoogleCloudAiplatformV1TunedModel::class;
  protected $tunedModelDataType = '';
  
  public $tunedModelDisplayName;
  protected $tuningDataStatsType = GoogleCloudAiplatformV1TuningDataStats::class;
  protected $tuningDataStatsDataType = '';
  
  public $updateTime;

  
  public function setBaseModel($baseModel)
  {
    $this->baseModel = $baseModel;
  }
  
  public function getBaseModel()
  {
    return $this->baseModel;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExperiment($experiment)
  {
    $this->experiment = $experiment;
  }
  
  public function getExperiment()
  {
    return $this->experiment;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreTunedModel(GoogleCloudAiplatformV1PreTunedModel $preTunedModel)
  {
    $this->preTunedModel = $preTunedModel;
  }
  
  public function getPreTunedModel()
  {
    return $this->preTunedModel;
  }
  
  public function setPreferenceOptimizationSpec(GoogleCloudAiplatformV1PreferenceOptimizationSpec $preferenceOptimizationSpec)
  {
    $this->preferenceOptimizationSpec = $preferenceOptimizationSpec;
  }
  
  public function getPreferenceOptimizationSpec()
  {
    return $this->preferenceOptimizationSpec;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSupervisedTuningSpec(GoogleCloudAiplatformV1SupervisedTuningSpec $supervisedTuningSpec)
  {
    $this->supervisedTuningSpec = $supervisedTuningSpec;
  }
  
  public function getSupervisedTuningSpec()
  {
    return $this->supervisedTuningSpec;
  }
  
  public function setTunedModel(GoogleCloudAiplatformV1TunedModel $tunedModel)
  {
    $this->tunedModel = $tunedModel;
  }
  
  public function getTunedModel()
  {
    return $this->tunedModel;
  }
  
  public function setTunedModelDisplayName($tunedModelDisplayName)
  {
    $this->tunedModelDisplayName = $tunedModelDisplayName;
  }
  
  public function getTunedModelDisplayName()
  {
    return $this->tunedModelDisplayName;
  }
  
  public function setTuningDataStats(GoogleCloudAiplatformV1TuningDataStats $tuningDataStats)
  {
    $this->tuningDataStats = $tuningDataStats;
  }
  
  public function getTuningDataStats()
  {
    return $this->tuningDataStats;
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


class_alias(GoogleCloudAiplatformV1TuningJob::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TuningJob');
