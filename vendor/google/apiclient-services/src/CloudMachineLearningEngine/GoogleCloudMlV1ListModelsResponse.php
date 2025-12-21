<?php


namespace Google\Service\CloudMachineLearningEngine;

class GoogleCloudMlV1ListModelsResponse extends \Google\Collection
{
  protected $collection_key = 'models';
  protected $modelsType = GoogleCloudMlV1Model::class;
  protected $modelsDataType = 'array';
  
  public $nextPageToken;

  
  public function setModels($models)
  {
    $this->models = $models;
  }
  
  public function getModels()
  {
    return $this->models;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudMlV1ListModelsResponse::class, 'Google_Service_CloudMachineLearningEngine_GoogleCloudMlV1ListModelsResponse');
