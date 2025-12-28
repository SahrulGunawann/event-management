<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StreamingReadFeatureValuesRequest extends \Google\Collection
{
  protected $collection_key = 'entityIds';
  
  public $entityIds;
  protected $featureSelectorType = GoogleCloudAiplatformV1FeatureSelector::class;
  protected $featureSelectorDataType = '';

  
  public function setEntityIds($entityIds)
  {
    $this->entityIds = $entityIds;
  }
  
  public function getEntityIds()
  {
    return $this->entityIds;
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


class_alias(GoogleCloudAiplatformV1StreamingReadFeatureValuesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StreamingReadFeatureValuesRequest');
