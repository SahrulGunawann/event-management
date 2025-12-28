<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1StudyConfig extends \Google\Collection
{
  
  public const ALGORITHM_ALGORITHM_UNSPECIFIED = 'ALGORITHM_UNSPECIFIED';
  
  public const ALGORITHM_GAUSSIAN_PROCESS_BANDIT = 'GAUSSIAN_PROCESS_BANDIT';
  
  public const ALGORITHM_GRID_SEARCH = 'GRID_SEARCH';
  
  public const ALGORITHM_RANDOM_SEARCH = 'RANDOM_SEARCH';
  protected $collection_key = 'parameters';
  
  public $algorithm;
  protected $automatedStoppingConfigType = GoogleCloudMlV1AutomatedStoppingConfig::class;
  protected $automatedStoppingConfigDataType = '';
  protected $metricsType = GoogleCloudMlV1StudyConfigMetricSpec::class;
  protected $metricsDataType = 'array';
  protected $parametersType = GoogleCloudMlV1StudyConfigParameterSpec::class;
  protected $parametersDataType = 'array';

  
  public function setAlgorithm($algorithm)
  {
    $this->algorithm = $algorithm;
  }
  
  public function getAlgorithm()
  {
    return $this->algorithm;
  }
  
  public function setAutomatedStoppingConfig(GoogleCloudMlV1AutomatedStoppingConfig $automatedStoppingConfig)
  {
    $this->automatedStoppingConfig = $automatedStoppingConfig;
  }
  
  public function getAutomatedStoppingConfig()
  {
    return $this->automatedStoppingConfig;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudMlV1StudyConfig::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1StudyConfig');
