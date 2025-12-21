<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1HyperparameterTuningJob extends \Google\Collection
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
  protected $collection_key = 'trials';
  
  public $createTime;
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $endTime;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $labels;
  
  public $maxFailedTrialCount;
  
  public $maxTrialCount;
  
  public $name;
  
  public $parallelTrialCount;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $startTime;
  
  public $state;
  protected $studySpecType = GoogleCloudAiplatformV1StudySpec::class;
  protected $studySpecDataType = '';
  protected $trialJobSpecType = GoogleCloudAiplatformV1CustomJobSpec::class;
  protected $trialJobSpecDataType = '';
  protected $trialsType = GoogleCloudAiplatformV1Trial::class;
  protected $trialsDataType = 'array';
  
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
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMaxFailedTrialCount($maxFailedTrialCount)
  {
    $this->maxFailedTrialCount = $maxFailedTrialCount;
  }
  
  public function getMaxFailedTrialCount()
  {
    return $this->maxFailedTrialCount;
  }
  
  public function setMaxTrialCount($maxTrialCount)
  {
    $this->maxTrialCount = $maxTrialCount;
  }
  
  public function getMaxTrialCount()
  {
    return $this->maxTrialCount;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParallelTrialCount($parallelTrialCount)
  {
    $this->parallelTrialCount = $parallelTrialCount;
  }
  
  public function getParallelTrialCount()
  {
    return $this->parallelTrialCount;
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
  
  public function setStudySpec(GoogleCloudAiplatformV1StudySpec $studySpec)
  {
    $this->studySpec = $studySpec;
  }
  
  public function getStudySpec()
  {
    return $this->studySpec;
  }
  
  public function setTrialJobSpec(GoogleCloudAiplatformV1CustomJobSpec $trialJobSpec)
  {
    $this->trialJobSpec = $trialJobSpec;
  }
  
  public function getTrialJobSpec()
  {
    return $this->trialJobSpec;
  }
  
  public function setTrials($trials)
  {
    $this->trials = $trials;
  }
  
  public function getTrials()
  {
    return $this->trials;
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


class_alias(GoogleCloudAiplatformV1HyperparameterTuningJob::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1HyperparameterTuningJob');
