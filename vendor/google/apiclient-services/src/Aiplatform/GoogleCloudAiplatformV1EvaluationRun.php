<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1EvaluationRun extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PENDING = 'PENDING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_INFERENCE = 'INFERENCE';
  
  public const STATE_GENERATING_RUBRICS = 'GENERATING_RUBRICS';
  
  public $completionTime;
  
  public $createTime;
  protected $dataSourceType = GoogleCloudAiplatformV1EvaluationRunDataSource::class;
  protected $dataSourceDataType = '';
  
  public $displayName;
  protected $errorType = GoogleRpcStatus::class;
  protected $errorDataType = '';
  protected $evaluationConfigType = GoogleCloudAiplatformV1EvaluationRunEvaluationConfig::class;
  protected $evaluationConfigDataType = '';
  protected $evaluationResultsType = GoogleCloudAiplatformV1EvaluationResults::class;
  protected $evaluationResultsDataType = '';
  
  public $evaluationSetSnapshot;
  protected $inferenceConfigsType = GoogleCloudAiplatformV1EvaluationRunInferenceConfig::class;
  protected $inferenceConfigsDataType = 'map';
  
  public $labels;
  
  public $metadata;
  
  public $name;
  
  public $state;

  
  public function setCompletionTime($completionTime)
  {
    $this->completionTime = $completionTime;
  }
  
  public function getCompletionTime()
  {
    return $this->completionTime;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDataSource(GoogleCloudAiplatformV1EvaluationRunDataSource $dataSource)
  {
    $this->dataSource = $dataSource;
  }
  
  public function getDataSource()
  {
    return $this->dataSource;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setError(GoogleRpcStatus $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setEvaluationConfig(GoogleCloudAiplatformV1EvaluationRunEvaluationConfig $evaluationConfig)
  {
    $this->evaluationConfig = $evaluationConfig;
  }
  
  public function getEvaluationConfig()
  {
    return $this->evaluationConfig;
  }
  
  public function setEvaluationResults(GoogleCloudAiplatformV1EvaluationResults $evaluationResults)
  {
    $this->evaluationResults = $evaluationResults;
  }
  
  public function getEvaluationResults()
  {
    return $this->evaluationResults;
  }
  
  public function setEvaluationSetSnapshot($evaluationSetSnapshot)
  {
    $this->evaluationSetSnapshot = $evaluationSetSnapshot;
  }
  
  public function getEvaluationSetSnapshot()
  {
    return $this->evaluationSetSnapshot;
  }
  
  public function setInferenceConfigs($inferenceConfigs)
  {
    $this->inferenceConfigs = $inferenceConfigs;
  }
  
  public function getInferenceConfigs()
  {
    return $this->inferenceConfigs;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleCloudAiplatformV1EvaluationRun::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1EvaluationRun');
