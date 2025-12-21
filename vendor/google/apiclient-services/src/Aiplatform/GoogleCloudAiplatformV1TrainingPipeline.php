<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TrainingPipeline extends \Google\Model
{
  
  public const STATE_PIPELINE_STATE_UNSPECIFIED = 'PIPELINE_STATE_UNSPECIFIED';
  
  public const STATE_PIPELINE_STATE_QUEUED = 'PIPELINE_STATE_QUEUED';
  
  public const STATE_PIPELINE_STATE_PENDING = 'PIPELINE_STATE_PENDING';
  
  public const STATE_PIPELINE_STATE_RUNNING = 'PIPELINE_STATE_RUNNING';
  
  public const STATE_PIPELINE_STATE_SUCCEEDED = 'PIPELINE_STATE_SUCCEEDED';
  
  public const STATE_PIPELINE_STATE_FAILED = 'PIPELINE_STATE_FAILED';
  
  public const STATE_PIPELINE_STATE_CANCELLING = 'PIPELINE_STATE_CANCELLING';
  
  public const STATE_PIPELINE_STATE_CANCELLED = 'PIPELINE_STATE_CANCELLED';
  
  public const STATE_PIPELINE_STATE_PAUSED = 'PIPELINE_STATE_PAUSED';
  
  public $createTime;
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $endTime;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  protected $inputDataConfigType = GoogleCloudAiplatformV1InputDataConfig::class;
  protected $inputDataConfigDataType = '';
  
  public $labels;
  
  public $modelId;
  protected $modelToUploadType = GoogleCloudAiplatformV1Model::class;
  protected $modelToUploadDataType = '';
  
  public $name;
  
  public $parentModel;
  
  public $startTime;
  
  public $state;
  
  public $trainingTaskDefinition;
  
  public $trainingTaskInputs;
  
  public $trainingTaskMetadata;
  
  public $updateTime;

  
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
  
  public function setInputDataConfig(GoogleCloudAiplatformV1InputDataConfig $inputDataConfig)
  {
    $this->inputDataConfig = $inputDataConfig;
  }
  
  public function getInputDataConfig()
  {
    return $this->inputDataConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setModelId($modelId)
  {
    $this->modelId = $modelId;
  }
  
  public function getModelId()
  {
    return $this->modelId;
  }
  
  public function setModelToUpload(GoogleCloudAiplatformV1Model $modelToUpload)
  {
    $this->modelToUpload = $modelToUpload;
  }
  
  public function getModelToUpload()
  {
    return $this->modelToUpload;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParentModel($parentModel)
  {
    $this->parentModel = $parentModel;
  }
  
  public function getParentModel()
  {
    return $this->parentModel;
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
  
  public function setTrainingTaskDefinition($trainingTaskDefinition)
  {
    $this->trainingTaskDefinition = $trainingTaskDefinition;
  }
  
  public function getTrainingTaskDefinition()
  {
    return $this->trainingTaskDefinition;
  }
  
  public function setTrainingTaskInputs($trainingTaskInputs)
  {
    $this->trainingTaskInputs = $trainingTaskInputs;
  }
  
  public function getTrainingTaskInputs()
  {
    return $this->trainingTaskInputs;
  }
  
  public function setTrainingTaskMetadata($trainingTaskMetadata)
  {
    $this->trainingTaskMetadata = $trainingTaskMetadata;
  }
  
  public function getTrainingTaskMetadata()
  {
    return $this->trainingTaskMetadata;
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


class_alias(GoogleCloudAiplatformV1TrainingPipeline::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TrainingPipeline');
