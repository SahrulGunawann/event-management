<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1AutoScaling extends \Google\Collection
{
  protected $collection_key = 'metrics';
  
  public $maxNodes;
  protected $metricsType = GoogleCloudMlV1MetricSpec::class;
  protected $metricsDataType = 'array';
  
  public $minNodes;

  
  public function setMaxNodes($maxNodes)
  {
    $this->maxNodes = $maxNodes;
  }
  
  public function getMaxNodes()
  {
    return $this->maxNodes;
  }
  
  public function setMetrics($metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setMinNodes($minNodes)
  {
    $this->minNodes = $minNodes;
  }
  
  public function getMinNodes()
  {
    return $this->minNodes;
  }
}


class_alias(GoogleCloudMlV1AutoScaling::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1AutoScaling');
