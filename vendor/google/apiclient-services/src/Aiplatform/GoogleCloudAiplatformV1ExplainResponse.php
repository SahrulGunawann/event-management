<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ExplainResponse extends \Google\Collection
{
  protected $collection_key = 'predictions';
  
  public $deployedModelId;
  protected $explanationsType = GoogleCloudAiplatformV1Explanation::class;
  protected $explanationsDataType = 'array';
  
  public $predictions;

  
  public function setDeployedModelId($deployedModelId)
  {
    $this->deployedModelId = $deployedModelId;
  }
  
  public function getDeployedModelId()
  {
    return $this->deployedModelId;
  }
  
  public function setExplanations($explanations)
  {
    $this->explanations = $explanations;
  }
  
  public function getExplanations()
  {
    return $this->explanations;
  }
  
  public function setPredictions($predictions)
  {
    $this->predictions = $predictions;
  }
  
  public function getPredictions()
  {
    return $this->predictions;
  }
}


class_alias(GoogleCloudAiplatformV1ExplainResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ExplainResponse');
