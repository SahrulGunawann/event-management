<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PredictLongRunningRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $instances;
  
  public $parameters;

  
  public function setInstances($instances)
  {
    $this->instances = $instances;
  }
  
  public function getInstances()
  {
    return $this->instances;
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


class_alias(GoogleCloudAiplatformV1PredictLongRunningRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PredictLongRunningRequest');
