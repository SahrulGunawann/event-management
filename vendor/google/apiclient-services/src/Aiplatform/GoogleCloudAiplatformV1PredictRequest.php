<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PredictRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $instances;
  
  public $labels;
  
  public $parameters;

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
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


class_alias(GoogleCloudAiplatformV1PredictRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PredictRequest');
