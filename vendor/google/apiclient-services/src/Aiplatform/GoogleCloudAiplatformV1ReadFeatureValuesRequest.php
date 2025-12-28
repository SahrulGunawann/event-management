<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1ReadFeatureValuesRequest extends \Google\Model
{
  
  public $entityId;
  protected $featureSelectorType = GoogleCloudAiplatformV1FeatureSelector::class;
  protected $featureSelectorDataType = '';

  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setFeatureSelector(GoogleCloudAiplatformV1FeatureSelector $featureSelector)
  {
    $this->featureSelector = $featureSelector;
  }
  
  public function getFeatureSelector()
  {
    return $this->featureSelector;
  }
}


class_alias(GoogleCloudAiplatformV1ReadFeatureValuesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1ReadFeatureValuesRequest');
