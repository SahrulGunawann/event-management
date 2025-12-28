<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListFeaturestoresResponse extends \Google\Collection
{
  protected $collection_key = 'featurestores';
  protected $featurestoresType = GoogleCloudAiplatformV1Featurestore::class;
  protected $featurestoresDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeaturestores($featurestores)
  {
    $this->featurestores = $featurestores;
  }
  
  public function getFeaturestores()
  {
    return $this->featurestores;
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


class_alias(GoogleCloudAiplatformV1ListFeaturestoresResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListFeaturestoresResponse');
