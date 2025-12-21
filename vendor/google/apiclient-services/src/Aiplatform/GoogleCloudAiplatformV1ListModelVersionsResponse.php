<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListModelVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'models';
  protected $modelsType = GoogleCloudAiplatformV1Model::class;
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


class_alias(GoogleCloudAiplatformV1ListModelVersionsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListModelVersionsResponse');
