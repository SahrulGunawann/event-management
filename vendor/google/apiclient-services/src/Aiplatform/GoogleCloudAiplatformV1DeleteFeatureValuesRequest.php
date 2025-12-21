<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeleteFeatureValuesRequest extends \Google\Model
{
  protected $selectEntityType = GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectEntity::class;
  protected $selectEntityDataType = '';
  protected $selectTimeRangeAndFeatureType = GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectTimeRangeAndFeature::class;
  protected $selectTimeRangeAndFeatureDataType = '';

  
  public function setSelectEntity(GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectEntity $selectEntity)
  {
    $this->selectEntity = $selectEntity;
  }
  
  public function getSelectEntity()
  {
    return $this->selectEntity;
  }
  
  public function setSelectTimeRangeAndFeature(GoogleCloudAiplatformV1DeleteFeatureValuesRequestSelectTimeRangeAndFeature $selectTimeRangeAndFeature)
  {
    $this->selectTimeRangeAndFeature = $selectTimeRangeAndFeature;
  }
  
  public function getSelectTimeRangeAndFeature()
  {
    return $this->selectTimeRangeAndFeature;
  }
}


class_alias(GoogleCloudAiplatformV1DeleteFeatureValuesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeleteFeatureValuesRequest');
