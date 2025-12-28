<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DataLabelingJob extends \Google\Collection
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
  protected $collection_key = 'specialistPools';
  protected $activeLearningConfigType = GoogleCloudAiplatformV1ActiveLearningConfig::class;
  protected $activeLearningConfigDataType = '';
  
  public $annotationLabels;
  
  public $createTime;
  protected $currentSpendType = GoogleTypeMoney::class;
  protected $currentSpendDataType = '';
  
  public $datasets;
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $inputs;
  
  public $inputsSchemaUri;
  
  public $instructionUri;
  
  public $labelerCount;
  
  public $labelingProgress;
  
  public $labels;
  
  public $name;
  
  public $specialistPools;
  
  public $state;
  
  public $updateTime;

  
  public function setActiveLearningConfig(GoogleCloudAiplatformV1ActiveLearningConfig $activeLearningConfig)
  {
    $this->activeLearningConfig = $activeLearningConfig;
  }
  
  public function getActiveLearningConfig()
  {
    return $this->activeLearningConfig;
  }
  
  public function setAnnotationLabels($annotationLabels)
  {
    $this->annotationLabels = $annotationLabels;
  }
  
  public function getAnnotationLabels()
  {
    return $this->annotationLabels;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCurrentSpend(GoogleTypeMoney $currentSpend)
  {
    $this->currentSpend = $currentSpend;
  }
  
  public function getCurrentSpend()
  {
    return $this->currentSpend;
  }
  
  public function setDatasets($datasets)
  {
    $this->datasets = $datasets;
  }
  
  public function getDatasets()
  {
    return $this->datasets;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEncryptionSpec(GoogleCloudAiplatformV1EncryptionSpec $encryptionSpec)
  {
    $this->encryptionSpec = $encryptionSpec;
  }
  
  public function getEncryptionSpec()
  {
    return $this->encryptionSpec;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
  }
  
  public function setInputsSchemaUri($inputsSchemaUri)
  {
    $this->inputsSchemaUri = $inputsSchemaUri;
  }
  
  public function getInputsSchemaUri()
  {
    return $this->inputsSchemaUri;
  }
  
  public function setInstructionUri($instructionUri)
  {
    $this->instructionUri = $instructionUri;
  }
  
  public function getInstructionUri()
  {
    return $this->instructionUri;
  }
  
  public function setLabelerCount($labelerCount)
  {
    $this->labelerCount = $labelerCount;
  }
  
  public function getLabelerCount()
  {
    return $this->labelerCount;
  }
  
  public function setLabelingProgress($labelingProgress)
  {
    $this->labelingProgress = $labelingProgress;
  }
  
  public function getLabelingProgress()
  {
    return $this->labelingProgress;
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
  
  public function setSpecialistPools($specialistPools)
  {
    $this->specialistPools = $specialistPools;
  }
  
  public function getSpecialistPools()
  {
    return $this->specialistPools;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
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


class_alias(GoogleCloudAiplatformV1DataLabelingJob::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DataLabelingJob');
