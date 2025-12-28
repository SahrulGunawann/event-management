<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaEvaluation extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  protected $collection_key = 'errorSamples';
  
  public $createTime;
  
  public $endTime;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  protected $errorSamplesType = GoogleRpcStatus::class;
  protected $errorSamplesDataType = 'array';
  protected $evaluationSpecType = GoogleCloudDiscoveryengineV1alphaEvaluationEvaluationSpec::class;
  protected $evaluationSpecDataType = '';
  
  public $name;
  protected $qualityMetricsType = GoogleCloudDiscoveryengineV1alphaQualityMetrics::class;
  protected $qualityMetricsDataType = '';
  
  public $state;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setErrorSamples($errorSamples)
  {
    $this->errorSamples = $errorSamples;
  }
  
  public function getErrorSamples()
  {
    return $this->errorSamples;
  }
  
  public function setEvaluationSpec(GoogleCloudDiscoveryengineV1alphaEvaluationEvaluationSpec $evaluationSpec)
  {
    $this->evaluationSpec = $evaluationSpec;
  }
  
  public function getEvaluationSpec()
  {
    return $this->evaluationSpec;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQualityMetrics(GoogleCloudDiscoveryengineV1alphaQualityMetrics $qualityMetrics)
  {
    $this->qualityMetrics = $qualityMetrics;
  }
  
  public function getQualityMetrics()
  {
    return $this->qualityMetrics;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaEvaluation::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaEvaluation');
