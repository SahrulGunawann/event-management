<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListFeatureOnlineStoresResponse extends \Google\Collection
{
  protected $collection_key = 'featureOnlineStores';
  protected $featureOnlineStoresType = GoogleCloudAiplatformV1FeatureOnlineStore::class;
  protected $featureOnlineStoresDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeatureOnlineStores($featureOnlineStores)
  {
    $this->featureOnlineStores = $featureOnlineStores;
  }
  
  public function getFeatureOnlineStores()
  {
    return $this->featureOnlineStores;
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


class_alias(GoogleCloudAiplatformV1ListFeatureOnlineStoresResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListFeatureOnlineStoresResponse');
