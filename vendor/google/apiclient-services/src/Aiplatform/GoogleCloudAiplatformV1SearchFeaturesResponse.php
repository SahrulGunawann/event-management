<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SearchFeaturesResponse extends \Google\Collection
{
  protected $collection_key = 'features';
  protected $featuresType = GoogleCloudAiplatformV1Feature::class;
  protected $featuresDataType = 'array';
  
  public $nextPageToken;

  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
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


class_alias(GoogleCloudAiplatformV1SearchFeaturesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SearchFeaturesResponse');
