<?php


namespace Google\Service\Config;

class Preview extends \Google\Collection
{
  
  public const ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_CLOUD_BUILD_PERMISSION_DENIED = 'CLOUD_BUILD_PERMISSION_DENIED';
  
  public const ERROR_CODE_BUCKET_CREATION_PERMISSION_DENIED = 'BUCKET_CREATION_PERMISSION_DENIED';
  
  public const ERROR_CODE_BUCKET_CREATION_FAILED = 'BUCKET_CREATION_FAILED';
  
  public const ERROR_CODE_DEPLOYMENT_LOCK_ACQUIRE_FAILED = 'DEPLOYMENT_LOCK_ACQUIRE_FAILED';
  
  public const ERROR_CODE_PREVIEW_BUILD_API_FAILED = 'PREVIEW_BUILD_API_FAILED';
  
  public const ERROR_CODE_PREVIEW_BUILD_RUN_FAILED = 'PREVIEW_BUILD_RUN_FAILED';
  
  public const ERROR_CODE_EXTERNAL_VALUE_SOURCE_IMPORT_FAILED = 'EXTERNAL_VALUE_SOURCE_IMPORT_FAILED';
  
  public const PREVIEW_MODE_PREVIEW_MODE_UNSPECIFIED = 'PREVIEW_MODE_UNSPECIFIED';
  
  public const PREVIEW_MODE_DEFAULT = 'DEFAULT';
  
  public const PREVIEW_MODE_DELETE = 'DELETE';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_APPLYING = 'APPLYING';
  
  public const STATE_STALE = 'STALE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_DELETED = 'DELETED';
  protected $collection_key = 'tfErrors';
  
  public $annotations;
  
  public $artifactsGcsBucket;
  
  public $build;
  
  public $createTime;
  
  public $deployment;
  
  public $errorCode;
  
  public $errorLogs;
  protected $errorStatusType = Status::class;
  protected $errorStatusDataType = '';
  
  public $labels;
  
  public $logs;
  
  public $name;
  protected $previewArtifactsType = PreviewArtifacts::class;
  protected $previewArtifactsDataType = '';
  
  public $previewMode;
  protected $providerConfigType = ProviderConfig::class;
  protected $providerConfigDataType = '';
  
  public $serviceAccount;
  
  public $state;
  protected $terraformBlueprintType = TerraformBlueprint::class;
  protected $terraformBlueprintDataType = '';
  protected $tfErrorsType = TerraformError::class;
  protected $tfErrorsDataType = 'array';
  
  public $tfVersion;
  
  public $tfVersionConstraint;
  
  public $workerPool;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setArtifactsGcsBucket($artifactsGcsBucket)
  {
    $this->artifactsGcsBucket = $artifactsGcsBucket;
  }
  
  public function getArtifactsGcsBucket()
  {
    return $this->artifactsGcsBucket;
  }
  
  public function setBuild($build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeployment($deployment)
  {
    $this->deployment = $deployment;
  }
  
  public function getDeployment()
  {
    return $this->deployment;
  }
  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setErrorLogs($errorLogs)
  {
    $this->errorLogs = $errorLogs;
  }
  
  public function getErrorLogs()
  {
    return $this->errorLogs;
  }
  
  public function setErrorStatus(Status $errorStatus)
  {
    $this->errorStatus = $errorStatus;
  }
  
  public function getErrorStatus()
  {
    return $this->errorStatus;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLogs($logs)
  {
    $this->logs = $logs;
  }
  
  public function getLogs()
  {
    return $this->logs;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreviewArtifacts(PreviewArtifacts $previewArtifacts)
  {
    $this->previewArtifacts = $previewArtifacts;
  }
  
  public function getPreviewArtifacts()
  {
    return $this->previewArtifacts;
  }
  
  public function setPreviewMode($previewMode)
  {
    $this->previewMode = $previewMode;
  }
  
  public function getPreviewMode()
  {
    return $this->previewMode;
  }
  
  public function setProviderConfig(ProviderConfig $providerConfig)
  {
    $this->providerConfig = $providerConfig;
  }
  
  public function getProviderConfig()
  {
    return $this->providerConfig;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTerraformBlueprint(TerraformBlueprint $terraformBlueprint)
  {
    $this->terraformBlueprint = $terraformBlueprint;
  }
  
  public function getTerraformBlueprint()
  {
    return $this->terraformBlueprint;
  }
  
  public function setTfErrors($tfErrors)
  {
    $this->tfErrors = $tfErrors;
  }
  
  public function getTfErrors()
  {
    return $this->tfErrors;
  }
  
  public function setTfVersion($tfVersion)
  {
    $this->tfVersion = $tfVersion;
  }
  
  public function getTfVersion()
  {
    return $this->tfVersion;
  }
  
  public function setTfVersionConstraint($tfVersionConstraint)
  {
    $this->tfVersionConstraint = $tfVersionConstraint;
  }
  
  public function getTfVersionConstraint()
  {
    return $this->tfVersionConstraint;
  }
  
  public function setWorkerPool($workerPool)
  {
    $this->workerPool = $workerPool;
  }
  
  public function getWorkerPool()
  {
    return $this->workerPool;
  }
}


class_alias(Preview::class, 'Google_Service_Config_Preview');
