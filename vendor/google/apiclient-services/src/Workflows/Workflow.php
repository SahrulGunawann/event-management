<?php


namespace Google\Service\Workflows;

class Workflow extends \Google\Collection
{
  
  public const CALL_LOG_LEVEL_CALL_LOG_LEVEL_UNSPECIFIED = 'CALL_LOG_LEVEL_UNSPECIFIED';
  
  public const CALL_LOG_LEVEL_LOG_ALL_CALLS = 'LOG_ALL_CALLS';
  
  public const CALL_LOG_LEVEL_LOG_ERRORS_ONLY = 'LOG_ERRORS_ONLY';
  
  public const CALL_LOG_LEVEL_LOG_NONE = 'LOG_NONE';
  
  public const EXECUTION_HISTORY_LEVEL_EXECUTION_HISTORY_LEVEL_UNSPECIFIED = 'EXECUTION_HISTORY_LEVEL_UNSPECIFIED';
  
  public const EXECUTION_HISTORY_LEVEL_EXECUTION_HISTORY_BASIC = 'EXECUTION_HISTORY_BASIC';
  
  public const EXECUTION_HISTORY_LEVEL_EXECUTION_HISTORY_DETAILED = 'EXECUTION_HISTORY_DETAILED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_UNAVAILABLE = 'UNAVAILABLE';
  protected $collection_key = 'allKmsKeysVersions';
  
  public $allKmsKeys;
  
  public $allKmsKeysVersions;
  
  public $callLogLevel;
  
  public $createTime;
  
  public $cryptoKeyName;
  
  public $cryptoKeyVersion;
  
  public $description;
  
  public $executionHistoryLevel;
  
  public $labels;
  
  public $name;
  
  public $revisionCreateTime;
  
  public $revisionId;
  
  public $serviceAccount;
  
  public $sourceContents;
  
  public $state;
  protected $stateErrorType = StateError::class;
  protected $stateErrorDataType = '';
  
  public $tags;
  
  public $updateTime;
  
  public $userEnvVars;

  
  public function setAllKmsKeys($allKmsKeys)
  {
    $this->allKmsKeys = $allKmsKeys;
  }
  
  public function getAllKmsKeys()
  {
    return $this->allKmsKeys;
  }
  
  public function setAllKmsKeysVersions($allKmsKeysVersions)
  {
    $this->allKmsKeysVersions = $allKmsKeysVersions;
  }
  
  public function getAllKmsKeysVersions()
  {
    return $this->allKmsKeysVersions;
  }
  
  public function setCallLogLevel($callLogLevel)
  {
    $this->callLogLevel = $callLogLevel;
  }
  
  public function getCallLogLevel()
  {
    return $this->callLogLevel;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCryptoKeyName($cryptoKeyName)
  {
    $this->cryptoKeyName = $cryptoKeyName;
  }
  
  public function getCryptoKeyName()
  {
    return $this->cryptoKeyName;
  }
  
  public function setCryptoKeyVersion($cryptoKeyVersion)
  {
    $this->cryptoKeyVersion = $cryptoKeyVersion;
  }
  
  public function getCryptoKeyVersion()
  {
    return $this->cryptoKeyVersion;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExecutionHistoryLevel($executionHistoryLevel)
  {
    $this->executionHistoryLevel = $executionHistoryLevel;
  }
  
  public function getExecutionHistoryLevel()
  {
    return $this->executionHistoryLevel;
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
  
  public function setRevisionCreateTime($revisionCreateTime)
  {
    $this->revisionCreateTime = $revisionCreateTime;
  }
  
  public function getRevisionCreateTime()
  {
    return $this->revisionCreateTime;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSourceContents($sourceContents)
  {
    $this->sourceContents = $sourceContents;
  }
  
  public function getSourceContents()
  {
    return $this->sourceContents;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateError(StateError $stateError)
  {
    $this->stateError = $stateError;
  }
  
  public function getStateError()
  {
    return $this->stateError;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserEnvVars($userEnvVars)
  {
    $this->userEnvVars = $userEnvVars;
  }
  
  public function getUserEnvVars()
  {
    return $this->userEnvVars;
  }
}


class_alias(Workflow::class, 'Google_Service_Workflows_Workflow');
