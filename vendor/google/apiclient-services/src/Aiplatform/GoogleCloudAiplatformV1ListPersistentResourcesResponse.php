<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListPersistentResourcesResponse extends \Google\Collection
{
  protected $collection_key = 'persistentResources';
  
  public $nextPageToken;
  protected $persistentResourcesType = GoogleCloudAiplatformV1PersistentResource::class;
  protected $persistentResourcesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPersistentResources($persistentResources)
  {
    $this->persistentResources = $persistentResources;
  }
  
  public function getPersistentResources()
  {
    return $this->persistentResources;
  }
}


class_alias(GoogleCloudAiplatformV1ListPersistentResourcesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListPersistentResourcesResponse');
