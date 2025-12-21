<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaListCustomModelsResponse extends \Google\Collection
{
  protected $collection_key = 'models';
  protected $modelsType = GoogleCloudDiscoveryengineV1alphaCustomTuningModel::class;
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


class_alias(GoogleCloudDiscoveryengineV1alphaListCustomModelsResponse::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaListCustomModelsResponse');
