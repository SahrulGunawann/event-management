<?php


namespace Google\Service\ContainerAnalysis;

class BuildStep extends \Google\Collection
{
  
  public const STATUS_STATUS_UNKNOWN = 'STATUS_UNKNOWN';
  
  public const STATUS_PENDING = 'PENDING';
  
  public const STATUS_QUEUING = 'QUEUING';
  
  public const STATUS_QUEUED = 'QUEUED';
  
  public const STATUS_WORKING = 'WORKING';
  
  public const STATUS_SUCCESS = 'SUCCESS';
  
  public const STATUS_FAILURE = 'FAILURE';
  
  public const STATUS_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public const STATUS_TIMEOUT = 'TIMEOUT';
  
  public const STATUS_CANCELLED = 'CANCELLED';
  
  public const STATUS_EXPIRED = 'EXPIRED';
  protected $collection_key = 'waitFor';
  
  public $allowExitCodes;
  
  public $allowFailure;
  
  public $args;
  
  public $automapSubstitutions;
  
  public $dir;
  
  public $entrypoint;
  
  public $env;
  
  public $exitCode;
  
  public $id;
  
  public $name;
  protected $pullTimingType = TimeSpan::class;
  protected $pullTimingDataType = '';
  
  public $remoteConfig;
  protected $resultsType = StepResult::class;
  protected $resultsDataType = 'array';
  
  public $script;
  
  public $secretEnv;
  
  public $status;
  
  public $timeout;
  protected $timingType = TimeSpan::class;
  protected $timingDataType = '';
  protected $volumesType = Volume::class;
  protected $volumesDataType = 'array';
  
  public $waitFor;

  
  public function setAllowExitCodes($allowExitCodes)
  {
    $this->allowExitCodes = $allowExitCodes;
  }
  
  public function getAllowExitCodes()
  {
    return $this->allowExitCodes;
  }
  
  public function setAllowFailure($allowFailure)
  {
    $this->allowFailure = $allowFailure;
  }
  
  public function getAllowFailure()
  {
    return $this->allowFailure;
  }
  
  public function setArgs($args)
  {
    $this->args = $args;
  }
  
  public function getArgs()
  {
    return $this->args;
  }
  
  public function setAutomapSubstitutions($automapSubstitutions)
  {
    $this->automapSubstitutions = $automapSubstitutions;
  }
  
  public function getAutomapSubstitutions()
  {
    return $this->automapSubstitutions;
  }
  
  public function setDir($dir)
  {
    $this->dir = $dir;
  }
  
  public function getDir()
  {
    return $this->dir;
  }
  
  public function setEntrypoint($entrypoint)
  {
    $this->entrypoint = $entrypoint;
  }
  
  public function getEntrypoint()
  {
    return $this->entrypoint;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setExitCode($exitCode)
  {
    $this->exitCode = $exitCode;
  }
  
  public function getExitCode()
  {
    return $this->exitCode;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPullTiming(TimeSpan $pullTiming)
  {
    $this->pullTiming = $pullTiming;
  }
  
  public function getPullTiming()
  {
    return $this->pullTiming;
  }
  
  public function setRemoteConfig($remoteConfig)
  {
    $this->remoteConfig = $remoteConfig;
  }
  
  public function getRemoteConfig()
  {
    return $this->remoteConfig;
  }
  
  public function setResults($results)
  {
    $this->results = $results;
  }
  
  public function getResults()
  {
    return $this->results;
  }
  
  public function setScript($script)
  {
    $this->script = $script;
  }
  
  public function getScript()
  {
    return $this->script;
  }
  
  public function setSecretEnv($secretEnv)
  {
    $this->secretEnv = $secretEnv;
  }
  
  public function getSecretEnv()
  {
    return $this->secretEnv;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
  
  public function setTiming(TimeSpan $timing)
  {
    $this->timing = $timing;
  }
  
  public function getTiming()
  {
    return $this->timing;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
  }
  
  public function setWaitFor($waitFor)
  {
    $this->waitFor = $waitFor;
  }
  
  public function getWaitFor()
  {
    return $this->waitFor;
  }
}


class_alias(BuildStep::class, 'Google_Service_ContainerAnalysis_BuildStep');
