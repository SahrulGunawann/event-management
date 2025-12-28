<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NasJob extends \Google\Model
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
  
  public $createTime;
  
  public $displayName;
  
  public $enableRestrictedImageTraining;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $endTime;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  
  public $labels;
  
  public $name;
  protected $nasJobOutputType = GoogleCloudAiplatformV1NasJobOutput::class;
  protected $nasJobOutputDataType = '';
  protected $nasJobSpecType = GoogleCloudAiplatformV1NasJobSpec::class;
  protected $nasJobSpecDataType = '';
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $startTime;
  
  public $state;
  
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
  
  public function setEnableRestrictedImageTraining($enableRestrictedImageTraining)
  {
    $this->enableRestrictedImageTraining = $enableRestrictedImageTraining;
  }
  
  public function getEnableRestrictedImageTraining()
  {
    return $this->enableRestrictedImageTraining;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNasJobOutput(GoogleCloudAiplatformV1NasJobOutput $nasJobOutput)
  {
    $this->nasJobOutput = $nasJobOutput;
  }
  
  public function getNasJobOutput()
  {
    return $this->nasJobOutput;
  }
  
  public function setNasJobSpec(GoogleCloudAiplatformV1NasJobSpec $nasJobSpec)
  {
    $this->nasJobSpec = $nasJobSpec;
  }
  
  public function getNasJobSpec()
  {
    return $this->nasJobSpec;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudAiplatformV1NasJob::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NasJob');
