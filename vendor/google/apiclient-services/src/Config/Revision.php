<?php


namespace Google\Service\Config;

class Revision extends \Google\Collection
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_CREATE = 'CREATE';
  
  public const ACTION_UPDATE = 'UPDATE';
  
  public const ACTION_DELETE = 'DELETE';
  
  public const ERROR_CODE_ERROR_CODE_UNSPECIFIED = 'ERROR_CODE_UNSPECIFIED';
  
  public const ERROR_CODE_CLOUD_BUILD_PERMISSION_DENIED = 'CLOUD_BUILD_PERMISSION_DENIED';
  
  public const ERROR_CODE_APPLY_BUILD_API_FAILED = 'APPLY_BUILD_API_FAILED';
  
  public const ERROR_CODE_APPLY_BUILD_RUN_FAILED = 'APPLY_BUILD_RUN_FAILED';
  
  public const ERROR_CODE_QUOTA_VALIDATION_FAILED = 'QUOTA_VALIDATION_FAILED';
  
  public const ERROR_CODE_EXTERNAL_VALUE_SOURCE_IMPORT_FAILED = 'EXTERNAL_VALUE_SOURCE_IMPORT_FAILED';
  
  public const QUOTA_VALIDATION_QUOTA_VALIDATION_UNSPECIFIED = 'QUOTA_VALIDATION_UNSPECIFIED';
  
  public const QUOTA_VALIDATION_ENABLED = 'ENABLED';
  
  public const QUOTA_VALIDATION_ENFORCED = 'ENFORCED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_APPLYING = 'APPLYING';
  
  public const STATE_APPLIED = 'APPLIED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'tfErrors';
  
  public $action;
  protected $applyResultsType = ApplyResults::class;
  protected $applyResultsDataType = '';
  
  public $build;
  
  public $createTime;
  
  public $errorCode;
  
  public $errorLogs;
  
  public $importExistingResources;
  
  public $logs;
  
  public $name;
  protected $providerConfigType = ProviderConfig::class;
  protected $providerConfigDataType = '';
  
  public $quotaValidation;
  
  public $quotaValidationResults;
  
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

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setApplyResults(ApplyResults $applyResults)
  {
    $this->applyResults = $applyResults;
  }
  
  public function getApplyResults()
  {
    return $this->applyResults;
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
  
  public function setQuotaValidationResults($quotaValidationResults)
  {
    $this->quotaValidationResults = $quotaValidationResults;
  }
  
  public function getQuotaValidationResults()
  {
    return $this->quotaValidationResults;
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


class_alias(Revision::class, 'Google_Service_Config_Revision');
