<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1TunedModel extends \Google\Collection
{
  protected $collection_key = 'checkpoints';
  protected $checkpointsType = GoogleCloudAiplatformV1TunedModelCheckpoint::class;
  protected $checkpointsDataType = 'array';
  
  public $endpoint;
  
  public $model;

  
  public function setCheckpoints($checkpoints)
  {
    $this->checkpoints = $checkpoints;
  }
  
  public function getCheckpoints()
  {
    return $this->checkpoints;
  }
  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
}


class_alias(GoogleCloudAiplatformV1TunedModel::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1TunedModel');
