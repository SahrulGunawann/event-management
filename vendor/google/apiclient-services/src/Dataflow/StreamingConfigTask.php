<?php


namespace Google\Service\Dataflow;

class StreamingConfigTask extends \Google\Collection
{
  protected $collection_key = 'streamingComputationConfigs';
  
  public $commitStreamChunkSizeBytes;
  
  public $getDataStreamChunkSizeBytes;
  
  public $maxWorkItemCommitBytes;
  protected $operationalLimitsType = StreamingOperationalLimits::class;
  protected $operationalLimitsDataType = '';
  protected $streamingComputationConfigsType = StreamingComputationConfig::class;
  protected $streamingComputationConfigsDataType = 'array';
  
  public $userStepToStateFamilyNameMap;
  
  public $userWorkerRunnerV1Settings;
  
  public $userWorkerRunnerV2Settings;
  
  public $windmillServiceEndpoint;
  
  public $windmillServicePort;

  
  public function setCommitStreamChunkSizeBytes($commitStreamChunkSizeBytes)
  {
    $this->commitStreamChunkSizeBytes = $commitStreamChunkSizeBytes;
  }
  
  public function getCommitStreamChunkSizeBytes()
  {
    return $this->commitStreamChunkSizeBytes;
  }
  
  public function setGetDataStreamChunkSizeBytes($getDataStreamChunkSizeBytes)
  {
    $this->getDataStreamChunkSizeBytes = $getDataStreamChunkSizeBytes;
  }
  
  public function getGetDataStreamChunkSizeBytes()
  {
    return $this->getDataStreamChunkSizeBytes;
  }
  
  public function setMaxWorkItemCommitBytes($maxWorkItemCommitBytes)
  {
    $this->maxWorkItemCommitBytes = $maxWorkItemCommitBytes;
  }
  
  public function getMaxWorkItemCommitBytes()
  {
    return $this->maxWorkItemCommitBytes;
  }
  
  public function setOperationalLimits(StreamingOperationalLimits $operationalLimits)
  {
    $this->operationalLimits = $operationalLimits;
  }
  
  public function getOperationalLimits()
  {
    return $this->operationalLimits;
  }
  
  public function setStreamingComputationConfigs($streamingComputationConfigs)
  {
    $this->streamingComputationConfigs = $streamingComputationConfigs;
  }
  
  public function getStreamingComputationConfigs()
  {
    return $this->streamingComputationConfigs;
  }
  
  public function setUserStepToStateFamilyNameMap($userStepToStateFamilyNameMap)
  {
    $this->userStepToStateFamilyNameMap = $userStepToStateFamilyNameMap;
  }
  
  public function getUserStepToStateFamilyNameMap()
  {
    return $this->userStepToStateFamilyNameMap;
  }
  
  public function setUserWorkerRunnerV1Settings($userWorkerRunnerV1Settings)
  {
    $this->userWorkerRunnerV1Settings = $userWorkerRunnerV1Settings;
  }
  
  public function getUserWorkerRunnerV1Settings()
  {
    return $this->userWorkerRunnerV1Settings;
  }
  
  public function setUserWorkerRunnerV2Settings($userWorkerRunnerV2Settings)
  {
    $this->userWorkerRunnerV2Settings = $userWorkerRunnerV2Settings;
  }
  
  public function getUserWorkerRunnerV2Settings()
  {
    return $this->userWorkerRunnerV2Settings;
  }
  
  public function setWindmillServiceEndpoint($windmillServiceEndpoint)
  {
    $this->windmillServiceEndpoint = $windmillServiceEndpoint;
  }
  
  public function getWindmillServiceEndpoint()
  {
    return $this->windmillServiceEndpoint;
  }
  
  public function setWindmillServicePort($windmillServicePort)
  {
    $this->windmillServicePort = $windmillServicePort;
  }
  
  public function getWindmillServicePort()
  {
    return $this->windmillServicePort;
  }
}


class_alias(StreamingConfigTask::class, 'Google_Service_Dataflow_StreamingConfigTask');
