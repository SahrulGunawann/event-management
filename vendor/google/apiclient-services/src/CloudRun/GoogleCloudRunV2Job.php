<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2Job extends \Google\Collection
{
  
  public const LAUNCH_STAGE_LAUNCH_STAGE_UNSPECIFIED = 'LAUNCH_STAGE_UNSPECIFIED';
  
  public const LAUNCH_STAGE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const LAUNCH_STAGE_PRELAUNCH = 'PRELAUNCH';
  
  public const LAUNCH_STAGE_EARLY_ACCESS = 'EARLY_ACCESS';
  
  public const LAUNCH_STAGE_ALPHA = 'ALPHA';
  
  public const LAUNCH_STAGE_BETA = 'BETA';
  
  public const LAUNCH_STAGE_GA = 'GA';
  
  public const LAUNCH_STAGE_DEPRECATED = 'DEPRECATED';
  protected $collection_key = 'conditions';
  
  public $annotations;
  protected $binaryAuthorizationType = GoogleCloudRunV2BinaryAuthorization::class;
  protected $binaryAuthorizationDataType = '';
  
  public $client;
  
  public $clientVersion;
  protected $conditionsType = GoogleCloudRunV2Condition::class;
  protected $conditionsDataType = 'array';
  
  public $createTime;
  
  public $creator;
  
  public $deleteTime;
  
  public $etag;
  
  public $executionCount;
  
  public $expireTime;
  
  public $generation;
  
  public $labels;
  
  public $lastModifier;
  protected $latestCreatedExecutionType = GoogleCloudRunV2ExecutionReference::class;
  protected $latestCreatedExecutionDataType = '';
  
  public $launchStage;
  
  public $name;
  
  public $observedGeneration;
  
  public $reconciling;
  
  public $runExecutionToken;
  
  public $satisfiesPzs;
  
  public $startExecutionToken;
  protected $templateType = GoogleCloudRunV2ExecutionTemplate::class;
  protected $templateDataType = '';
  protected $terminalConditionType = GoogleCloudRunV2Condition::class;
  protected $terminalConditionDataType = '';
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setBinaryAuthorization(GoogleCloudRunV2BinaryAuthorization $binaryAuthorization)
  {
    $this->binaryAuthorization = $binaryAuthorization;
  }
  
  public function getBinaryAuthorization()
  {
    return $this->binaryAuthorization;
  }
  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setClientVersion($clientVersion)
  {
    $this->clientVersion = $clientVersion;
  }
  
  public function getClientVersion()
  {
    return $this->clientVersion;
  }
  
  public function setConditions($conditions)
  {
    $this->conditions = $conditions;
  }
  
  public function getConditions()
  {
    return $this->conditions;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreator($creator)
  {
    $this->creator = $creator;
  }
  
  public function getCreator()
  {
    return $this->creator;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setExecutionCount($executionCount)
  {
    $this->executionCount = $executionCount;
  }
  
  public function getExecutionCount()
  {
    return $this->executionCount;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setGeneration($generation)
  {
    $this->generation = $generation;
  }
  
  public function getGeneration()
  {
    return $this->generation;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastModifier($lastModifier)
  {
    $this->lastModifier = $lastModifier;
  }
  
  public function getLastModifier()
  {
    return $this->lastModifier;
  }
  
  public function setLatestCreatedExecution(GoogleCloudRunV2ExecutionReference $latestCreatedExecution)
  {
    $this->latestCreatedExecution = $latestCreatedExecution;
  }
  
  public function getLatestCreatedExecution()
  {
    return $this->latestCreatedExecution;
  }
  
  public function setLaunchStage($launchStage)
  {
    $this->launchStage = $launchStage;
  }
  
  public function getLaunchStage()
  {
    return $this->launchStage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObservedGeneration($observedGeneration)
  {
    $this->observedGeneration = $observedGeneration;
  }
  
  public function getObservedGeneration()
  {
    return $this->observedGeneration;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setRunExecutionToken($runExecutionToken)
  {
    $this->runExecutionToken = $runExecutionToken;
  }
  
  public function getRunExecutionToken()
  {
    return $this->runExecutionToken;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setStartExecutionToken($startExecutionToken)
  {
    $this->startExecutionToken = $startExecutionToken;
  }
  
  public function getStartExecutionToken()
  {
    return $this->startExecutionToken;
  }
  
  public function setTemplate(GoogleCloudRunV2ExecutionTemplate $template)
  {
    $this->template = $template;
  }
  
  public function getTemplate()
  {
    return $this->template;
  }
  
  public function setTerminalCondition(GoogleCloudRunV2Condition $terminalCondition)
  {
    $this->terminalCondition = $terminalCondition;
  }
  
  public function getTerminalCondition()
  {
    return $this->terminalCondition;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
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


class_alias(GoogleCloudRunV2Job::class, 'Google_Service_CloudRun_GoogleCloudRunV2Job');
