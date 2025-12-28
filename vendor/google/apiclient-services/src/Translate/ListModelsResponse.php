<?php


namespace Google\Service\Translate;

class ListModelsResponse extends \Google\Collection
{
  protected $collection_key = 'models';
  protected $modelsType = Model::class;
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


class_alias(ListModelsResponse::class, 'Google_Service_Translate_ListModelsResponse');
