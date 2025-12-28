<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1BatchCreateFeaturesResponse extends \Google\Collection
{
  protected $collection_key = 'features';
  protected $featuresType = GoogleCloudAiplatformV1Feature::class;
  protected $featuresDataType = 'array';

  
  public function setFeatures($features)
  {
    $this->features = $features;
  }
  
  public function getFeatures()
  {
    return $this->features;
  }
}


class_alias(GoogleCloudAiplatformV1BatchCreateFeaturesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1BatchCreateFeaturesResponse');
