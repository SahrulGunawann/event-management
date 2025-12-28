<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaListCustomModelsResponse extends \Google\Collection
{
  protected $collection_key = 'models';
  protected $modelsType = GoogleCloudDiscoveryengineV1betaCustomTuningModel::class;
  protected $modelsDataType = 'array';

  
  public function setModels($models)
  {
    $this->models = $models;
  }
  
  public function getModels()
  {
    return $this->models;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaListCustomModelsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaListCustomModelsResponse');
