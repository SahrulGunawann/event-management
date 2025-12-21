<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListMetadataStoresResponse extends \Google\Collection
{
  protected $collection_key = 'metadataStores';
  protected $metadataStoresType = GoogleCloudAiplatformV1MetadataStore::class;
  protected $metadataStoresDataType = 'array';
  
  public $nextPageToken;

  
  public function setMetadataStores($metadataStores)
  {
    $this->metadataStores = $metadataStores;
  }
  
  public function getMetadataStores()
  {
    return $this->metadataStores;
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


class_alias(GoogleCloudAiplatformV1ListMetadataStoresResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListMetadataStoresResponse');
