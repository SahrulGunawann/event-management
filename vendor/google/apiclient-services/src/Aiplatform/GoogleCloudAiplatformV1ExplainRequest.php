<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplainRequest extends \Google\Collection
{
  protected $collection_key = 'instances';
  
  public $deployedModelId;
  protected $explanationSpecOverrideType = GoogleCloudAiplatformV1ExplanationSpecOverride::class;
  protected $explanationSpecOverrideDataType = '';
  
  public $instances;
  
  public $parameters;

  
  public function setDeployedModelId($deployedModelId)
  {
    $this->deployedModelId = $deployedModelId;
  }
  
  public function getDeployedModelId()
  {
    return $this->deployedModelId;
  }
  
  public function setExplanationSpecOverride(GoogleCloudAiplatformV1ExplanationSpecOverride $explanationSpecOverride)
  {
    $this->explanationSpecOverride = $explanationSpecOverride;
  }
  
  public function getExplanationSpecOverride()
  {
    return $this->explanationSpecOverride;
  }
  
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


class_alias(GoogleCloudAiplatformV1ExplainRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplainRequest');
