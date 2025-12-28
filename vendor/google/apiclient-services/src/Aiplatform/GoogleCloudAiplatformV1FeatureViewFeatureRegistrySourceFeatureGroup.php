<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureViewFeatureRegistrySourceFeatureGroup extends \Google\Collection
{
  protected $collection_key = 'featureIds';
  
  public $featureGroupId;
  
  public $featureIds;

  
  public function setFeatureGroupId($featureGroupId)
  {
    $this->featureGroupId = $featureGroupId;
  }
  
  public function getFeatureGroupId()
  {
    return $this->featureGroupId;
  }
  
  public function setFeatureIds($featureIds)
  {
    $this->featureIds = $featureIds;
  }
  
  public function getFeatureIds()
  {
    return $this->featureIds;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureViewFeatureRegistrySourceFeatureGroup::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureViewFeatureRegistrySourceFeatureGroup');
