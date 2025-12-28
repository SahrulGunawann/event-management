<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NotebookExecutionJob extends \Google\Model
{
  
  public const JOB_STATE_JOB_STATE_UNSPECIFIED = 'JOB_STATE_UNSPECIFIED';
  
  public const JOB_STATE_JOB_STATE_QUEUED = 'JOB_STATE_QUEUED';
  
  public const JOB_STATE_JOB_STATE_PENDING = 'JOB_STATE_PENDING';
  
  public const JOB_STATE_JOB_STATE_RUNNING = 'JOB_STATE_RUNNING';
  
  public const JOB_STATE_JOB_STATE_SUCCEEDED = 'JOB_STATE_SUCCEEDED';
  
  public const JOB_STATE_JOB_STATE_FAILED = 'JOB_STATE_FAILED';
  
  public const JOB_STATE_JOB_STATE_CANCELLING = 'JOB_STATE_CANCELLING';
  
  public const JOB_STATE_JOB_STATE_CANCELLED = 'JOB_STATE_CANCELLED';
  
  public const JOB_STATE_JOB_STATE_PAUSED = 'JOB_STATE_PAUSED';
  
  public const JOB_STATE_JOB_STATE_EXPIRED = 'JOB_STATE_EXPIRED';
  
  public const JOB_STATE_JOB_STATE_UPDATING = 'JOB_STATE_UPDATING';
  
  public const JOB_STATE_JOB_STATE_PARTIALLY_SUCCEEDED = 'JOB_STATE_PARTIALLY_SUCCEEDED';
  
  public $createTime;
  protected $customEnvironmentSpecType = GoogleCloudAiplatformV1NotebookExecutionJobCustomEnvironmentSpec::class;
  protected $customEnvironmentSpecDataType = '';
  protected $dataformRepositorySourceType = GoogleCloudAiplatformV1NotebookExecutionJobDataformRepositorySource::class;
  protected $dataformRepositorySourceDataType = '';
  protected $directNotebookSourceType = GoogleCloudAiplatformV1NotebookExecutionJobDirectNotebookSource::class;
  protected $directNotebookSourceDataType = '';
  
  public $displayName;
  protected $encryptionSpecType = GoogleCloudAiplatformV1EncryptionSpec::class;
  protected $encryptionSpecDataType = '';
  
  public $executionTimeout;
  
  public $executionUser;
  protected $gcsNotebookSourceType = GoogleCloudAiplatformV1NotebookExecutionJobGcsNotebookSource::class;
  protected $gcsNotebookSourceDataType = '';
  
  public $gcsOutputUri;
  
  public $jobState;
  
  public $kernelName;
  
  public $labels;
  
  public $name;
  
  public $notebookRuntimeTemplateResourceName;
  
  public $scheduleResourceName;
  
  public $serviceAccount;
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';
  
  public $updateTime;
  protected $workbenchRuntimeType = GoogleCloudAiplatformV1NotebookExecutionJobWorkbenchRuntime::class;
  protected $workbenchRuntimeDataType = '';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomEnvironmentSpec(GoogleCloudAiplatformV1NotebookExecutionJobCustomEnvironmentSpec $customEnvironmentSpec)
  {
    $this->customEnvironmentSpec = $customEnvironmentSpec;
  }
  
  public function getCustomEnvironmentSpec()
  {
    return $this->customEnvironmentSpec;
  }
  
  public function setDataformRepositorySource(GoogleCloudAiplatformV1NotebookExecutionJobDataformRepositorySource $dataformRepositorySource)
  {
    $this->dataformRepositorySource = $dataformRepositorySource;
  }
  
  public function getDataformRepositorySource()
  {
    return $this->dataformRepositorySource;
  }
  
  public function setDirectNotebookSource(GoogleCloudAiplatformV1NotebookExecutionJobDirectNotebookSource $directNotebookSource)
  {
    $this->directNotebookSource = $directNotebookSource;
  }
  
  public function getDirectNotebookSource()
  {
    return $this->directNotebookSource;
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
  
  public function setExecutionTimeout($executionTimeout)
  {
    $this->executionTimeout = $executionTimeout;
  }
  
  public function getExecutionTimeout()
  {
    return $this->executionTimeout;
  }
  
  public function setExecutionUser($executionUser)
  {
    $this->executionUser = $executionUser;
  }
  
  public function getExecutionUser()
  {
    return $this->executionUser;
  }
  
  public function setGcsNotebookSource(GoogleCloudAiplatformV1NotebookExecutionJobGcsNotebookSource $gcsNotebookSource)
  {
    $this->gcsNotebookSource = $gcsNotebookSource;
  }
  
  public function getGcsNotebookSource()
  {
    return $this->gcsNotebookSource;
  }
  
  public function setGcsOutputUri($gcsOutputUri)
  {
    $this->gcsOutputUri = $gcsOutputUri;
  }
  
  public function getGcsOutputUri()
  {
    return $this->gcsOutputUri;
  }
  
  public function setJobState($jobState)
  {
    $this->jobState = $jobState;
  }
  
  public function getJobState()
  {
    return $this->jobState;
  }
  
  public function setKernelName($kernelName)
  {
    $this->kernelName = $kernelName;
  }
  
  public function getKernelName()
  {
    return $this->kernelName;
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
  
  public function setNotebookRuntimeTemplateResourceName($notebookRuntimeTemplateResourceName)
  {
    $this->notebookRuntimeTemplateResourceName = $notebookRuntimeTemplateResourceName;
  }
  
  public function getNotebookRuntimeTemplateResourceName()
  {
    return $this->notebookRuntimeTemplateResourceName;
  }
  
  public function setScheduleResourceName($scheduleResourceName)
  {
    $this->scheduleResourceName = $scheduleResourceName;
  }
  
  public function getScheduleResourceName()
  {
    return $this->scheduleResourceName;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setWorkbenchRuntime(GoogleCloudAiplatformV1NotebookExecutionJobWorkbenchRuntime $workbenchRuntime)
  {
    $this->workbenchRuntime = $workbenchRuntime;
  }
  
  public function getWorkbenchRuntime()
  {
    return $this->workbenchRuntime;
  }
}


class_alias(GoogleCloudAiplatformV1NotebookExecutionJob::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NotebookExecutionJob');
