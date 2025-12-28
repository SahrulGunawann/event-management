<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DestinationFeatureSetting extends \Google\Model
{
  
  public $destinationField;
  
  public $featureId;

  
  public function setDestinationField($destinationField)
  {
    $this->destinationField = $destinationField;
  }
  
  public function getDestinationField()
  {
    return $this->destinationField;
  }
  
  public function setFeatureId($featureId)
  {
    $this->featureId = $featureId;
  }
  
  public function getFeatureId()
  {
    return $this->featureId;
  }
}


class_alias(GoogleCloudAiplatformV1DestinationFeatureSetting::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DestinationFeatureSetting');
