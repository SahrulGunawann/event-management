<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1CreateFeatureRequest extends \Google\Model
{
  protected $featureType = GoogleCloudAiplatformV1Feature::class;
  protected $featureDataType = '';
  
  public $featureId;
  
  public $parent;

  
  public function setFeature(GoogleCloudAiplatformV1Feature $feature)
  {
    $this->feature = $feature;
  }
  
  public function getFeature()
  {
    return $this->feature;
  }
  
  public function setFeatureId($featureId)
  {
    $this->featureId = $featureId;
  }
  
  public function getFeatureId()
  {
    return $this->featureId;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(GoogleCloudAiplatformV1CreateFeatureRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1CreateFeatureRequest');
