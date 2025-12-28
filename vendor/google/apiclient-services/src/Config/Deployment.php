<?php


namespace Google\Service\Config;

class Deployment extends \Google\Collection
{
  
  public const ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_REVISION_FAILED = 'REVISION_FAILED';
  
  public const ERROR_CODE_CLOUD_BUILD_PERMISSION_DENIED = 'CLOUD_BUILD_PERMISSION_DENIED';
  
  public const ERROR_CODE_DELETE_BUILD_API_FAILED = 'DELETE_BUILD_API_FAILED';
  
  public const ERROR_CODE_DELETE_BUILD_RUN_FAILED = 'DELETE_BUILD_RUN_FAILED';
  
  public const ERROR_CODE_BUCKET_CREATION_PERMISSION_DENIED = 'BUCKET_CREATION_PERMISSION_DENIED';
  
  public const ERROR_CODE_BUCKET_CREATION_FAILED = 'BUCKET_CREATION_FAILED';
  
  public const ERROR_CODE_EXTERNAL_VALUE_SOURCE_IMPORT_FAILED = 'EXTERNAL_VALUE_SOURCE_IMPORT_FAILED';
  
  public const LOCK_STATE_LOCK_STATE_UNSPECIFIED = 'LOCK_STATE_UNSPECIFIED';
  
  public const LOCK_STATE_LOCKED = 'LOCKED';
  
  public const LOCK_STATE_UNLOCKED = 'UNLOCKED';
  
  public const LOCK_STATE_LOCKING = 'LOCKING';
  
  public const LOCK_STATE_UNLOCKING = 'UNLOCKING';
  
  public const LOCK_STATE_LOCK_FAILED = 'LOCK_FAILED';
  
  public const LOCK_STATE_UNLOCK_FAILED = 'UNLOCK_FAILED';
  
  public const QUOTA_VALIDATION_QUOTA_VALIDATION_UNSPECIFIED = 'QUOTA_VALIDATION_UNSPECIFIED';
  
  public const QUOTA_VALIDATION_ENABLED = 'ENABLED';
  
  public const QUOTA_VALIDATION_ENFORCED = 'ENFORCED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_DELETED = 'DELETED';
  protected $collection_key = 'tfErrors';
  
  public $annotations;
  
  public $artifactsGcsBucket;
  
  public $createTime;
  
  public $deleteBuild;
  
  public $deleteLogs;
  protected $deleteResultsType = ApplyResults::class;
  protected $deleteResultsDataType = '';
  
  public $errorCode;
  
  public $errorLogs;
  
  public $importExistingResources;
  
  public $labels;
  
  public $latestRevision;
  
  public $lockState;
  
  public $name;
  protected $providerConfigType = ProviderConfig::class;
  protected $providerConfigDataType = '';
  
  public $quotaValidation;
  
  public $serviceAccount;
  
  public $state;
  
  public $stateDetail;
  protected $terraformBlueprintType = TerraformBlueprint::class;
  protected $terraformBlueprintDataType = '';
  protected $tfErrorsType = TerraformError::class;
  protected $tfErrorsDataType = 'array';
  
  public $tfVersion;
  
  public $tfVersionConstraint;
  
  public $updateTime;
  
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
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteBuild($deleteBuild)
  {
    $this->deleteBuild = $deleteBuild;
  }
  
  public function getDeleteBuild()
  {
    return $this->deleteBuild;
  }
  
  public function setDeleteLogs($deleteLogs)
  {
    $this->deleteLogs = $deleteLogs;
  }
  
  public function getDeleteLogs()
  {
    return $this->deleteLogs;
  }
  
  public function setDeleteResults(ApplyResults $deleteResults)
  {
    $this->deleteResults = $deleteResults;
  }
  
  public function getDeleteResults()
  {
    return $this->deleteResults;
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
  
  public function setImportExistingResources($importExistingResources)
  {
    $this->importExistingResources = $importExistingResources;
  }
  
  public function getImportExistingResources()
  {
    return $this->importExistingResources;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLatestRevision($latestRevision)
  {
    $this->latestRevision = $latestRevision;
  }
  
  public function getLatestRevision()
  {
    return $this->latestRevision;
  }
  
  public function setLockState($lockState)
  {
    $this->lockState = $lockState;
  }
  
  public function getLockState()
  {
    return $this->lockState;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProviderConfig(ProviderConfig $providerConfig)
  {
    $this->providerConfig = $providerConfig;
  }
  
  public function getProviderConfig()
  {
    return $this->providerConfig;
  }
  
  public function setQuotaValidation($quotaValidation)
  {
    $this->quotaValidation = $quotaValidation;
  }
  
  public function getQuotaValidation()
  {
    return $this->quotaValidation;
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
  
  public function setStateDetail($stateDetail)
  {
    $this->stateDetail = $stateDetail;
  }
  
  public function getStateDetail()
  {
    return $this->stateDetail;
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
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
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


class_alias(Deployment::class, 'Google_Service_Config_Deployment');
