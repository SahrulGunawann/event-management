<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeployResponse extends \Google\Model
{
  
  public $endpoint;
  
  public $model;
  
  public $publisherModel;

  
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
  
  public function setPublisherModel($publisherModel)
  {
    $this->publisherModel = $publisherModel;
  }
  
  public function getPublisherModel()
  {
    return $this->publisherModel;
  }
}


class_alias(GoogleCloudAiplatformV1DeployResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeployResponse');
