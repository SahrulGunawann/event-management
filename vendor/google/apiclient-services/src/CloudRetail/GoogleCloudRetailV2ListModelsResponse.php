<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ListModelsResponse extends \Google\Collection
{
  protected $collection_key = 'models';
  protected $modelsType = GoogleCloudRetailV2Model::class;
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


class_alias(GoogleCloudRetailV2ListModelsResponse::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ListModelsResponse');
