<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ListFeaturesResponse extends \Google\Collection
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


class_alias(GoogleCloudAiplatformV1ListFeaturesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ListFeaturesResponse');
