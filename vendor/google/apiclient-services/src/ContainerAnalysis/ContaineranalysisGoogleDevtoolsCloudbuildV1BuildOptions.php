<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1BuildOptions extends \Google\Collection
{
  
  public const DEFAULT_LOGS_BUCKET_BEHAVIOR_DEFAULT_LOGS_BUCKET_BEHAVIOR_UNSPECIFIED = 'DEFAULT_LOGS_BUCKET_BEHAVIOR_UNSPECIFIED';
  
  public const DEFAULT_LOGS_BUCKET_BEHAVIOR_REGIONAL_USER_OWNED_BUCKET = 'REGIONAL_USER_OWNED_BUCKET';
  
  public const DEFAULT_LOGS_BUCKET_BEHAVIOR_LEGACY_BUCKET = 'LEGACY_BUCKET';
  
  public const LOG_STREAMING_OPTION_STREAM_DEFAULT = 'STREAM_DEFAULT';
  
  public const LOG_STREAMING_OPTION_STREAM_ON = 'STREAM_ON';
  
  public const LOG_STREAMING_OPTION_STREAM_OFF = 'STREAM_OFF';
  
  public const LOGGING_LOGGING_UNSPECIFIED = 'LOGGING_UNSPECIFIED';
  
  public const LOGGING_LEGACY = 'LEGACY';
  
  public const LOGGING_GCS_ONLY = 'GCS_ONLY';
  
  public const LOGGING_STACKDRIVER_ONLY = 'STACKDRIVER_ONLY';
  
  public const LOGGING_CLOUD_LOGGING_ONLY = 'CLOUD_LOGGING_ONLY';
  
  public const LOGGING_NONE = 'NONE';
  
  public const MACHINE_TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const MACHINE_TYPE_N1_HIGHCPU_8 = 'N1_HIGHCPU_8';
  
  public const MACHINE_TYPE_N1_HIGHCPU_32 = 'N1_HIGHCPU_32';
  
  public const MACHINE_TYPE_E2_HIGHCPU_8 = 'E2_HIGHCPU_8';
  
  public const MACHINE_TYPE_E2_HIGHCPU_32 = 'E2_HIGHCPU_32';
  
  public const MACHINE_TYPE_E2_MEDIUM = 'E2_MEDIUM';
  
  public const REQUESTED_VERIFY_OPTION_NOT_VERIFIED = 'NOT_VERIFIED';
  
  public const REQUESTED_VERIFY_OPTION_VERIFIED = 'VERIFIED';
  
  public const SUBSTITUTION_OPTION_MUST_MATCH = 'MUST_MATCH';
  
  public const SUBSTITUTION_OPTION_ALLOW_LOOSE = 'ALLOW_LOOSE';
  protected $collection_key = 'volumes';
  
  public $automapSubstitutions;
  
  public $defaultLogsBucketBehavior;
  
  public $diskSizeGb;
  
  public $dynamicSubstitutions;
  
  public $enableStructuredLogging;
  
  public $env;
  
  public $logStreamingOption;
  
  public $logging;
  
  public $machineType;
  protected $poolType = ContaineranalysisGoogleDevtoolsCloudbuildV1BuildOptionsPoolOption::class;
  protected $poolDataType = '';
  
  public $pubsubTopic;
  
  public $requestedVerifyOption;
  
  public $secretEnv;
  
  public $sourceProvenanceHash;
  
  public $substitutionOption;
  protected $volumesType = ContaineranalysisGoogleDevtoolsCloudbuildV1Volume::class;
  protected $volumesDataType = 'array';
  
  public $workerPool;

  
  public function setAutomapSubstitutions($automapSubstitutions)
  {
    $this->automapSubstitutions = $automapSubstitutions;
  }
  
  public function getAutomapSubstitutions()
  {
    return $this->automapSubstitutions;
  }
  
  public function setDefaultLogsBucketBehavior($defaultLogsBucketBehavior)
  {
    $this->defaultLogsBucketBehavior = $defaultLogsBucketBehavior;
  }
  
  public function getDefaultLogsBucketBehavior()
  {
    return $this->defaultLogsBucketBehavior;
  }
  
  public function setDiskSizeGb($diskSizeGb)
  {
    $this->diskSizeGb = $diskSizeGb;
  }
  
  public function getDiskSizeGb()
  {
    return $this->diskSizeGb;
  }
  
  public function setDynamicSubstitutions($dynamicSubstitutions)
  {
    $this->dynamicSubstitutions = $dynamicSubstitutions;
  }
  
  public function getDynamicSubstitutions()
  {
    return $this->dynamicSubstitutions;
  }
  
  public function setEnableStructuredLogging($enableStructuredLogging)
  {
    $this->enableStructuredLogging = $enableStructuredLogging;
  }
  
  public function getEnableStructuredLogging()
  {
    return $this->enableStructuredLogging;
  }
  
  public function setEnv($env)
  {
    $this->env = $env;
  }
  
  public function getEnv()
  {
    return $this->env;
  }
  
  public function setLogStreamingOption($logStreamingOption)
  {
    $this->logStreamingOption = $logStreamingOption;
  }
  
  public function getLogStreamingOption()
  {
    return $this->logStreamingOption;
  }
  
  public function setLogging($logging)
  {
    $this->logging = $logging;
  }
  
  public function getLogging()
  {
    return $this->logging;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setPool(ContaineranalysisGoogleDevtoolsCloudbuildV1BuildOptionsPoolOption $pool)
  {
    $this->pool = $pool;
  }
  
  public function getPool()
  {
    return $this->pool;
  }
  
  public function setPubsubTopic($pubsubTopic)
  {
    $this->pubsubTopic = $pubsubTopic;
  }
  
  public function getPubsubTopic()
  {
    return $this->pubsubTopic;
  }
  
  public function setRequestedVerifyOption($requestedVerifyOption)
  {
    $this->requestedVerifyOption = $requestedVerifyOption;
  }
  
  public function getRequestedVerifyOption()
  {
    return $this->requestedVerifyOption;
  }
  
  public function setSecretEnv($secretEnv)
  {
    $this->secretEnv = $secretEnv;
  }
  
  public function getSecretEnv()
  {
    return $this->secretEnv;
  }
  
  public function setSourceProvenanceHash($sourceProvenanceHash)
  {
    $this->sourceProvenanceHash = $sourceProvenanceHash;
  }
  
  public function getSourceProvenanceHash()
  {
    return $this->sourceProvenanceHash;
  }
  
  public function setSubstitutionOption($substitutionOption)
  {
    $this->substitutionOption = $substitutionOption;
  }
  
  public function getSubstitutionOption()
  {
    return $this->substitutionOption;
  }
  
  public function setVolumes($volumes)
  {
    $this->volumes = $volumes;
  }
  
  public function getVolumes()
  {
    return $this->volumes;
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


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1BuildOptions::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1BuildOptions');
