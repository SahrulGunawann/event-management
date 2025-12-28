<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1ListCustomModelsResponse extends \Google\Collection
{
  protected $collection_key = 'models';
  protected $modelsType = GoogleCloudDiscoveryengineV1CustomTuningModel::class;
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


class_alias(GoogleCloudDiscoveryengineV1ListCustomModelsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1ListCustomModelsResponse');
