<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1DeleteFeatureValuesResponse extends \Google\Model
{
  protected $selectEntityType = GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectEntity::class;
  protected $selectEntityDataType = '';
  protected $selectTimeRangeAndFeatureType = GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectTimeRangeAndFeature::class;
  protected $selectTimeRangeAndFeatureDataType = '';

  
  public function setSelectEntity(GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectEntity $selectEntity)
  {
    $this->selectEntity = $selectEntity;
  }
  
  public function getSelectEntity()
  {
    return $this->selectEntity;
  }
  
  public function setSelectTimeRangeAndFeature(GoogleCloudAiplatformV1DeleteFeatureValuesResponseSelectTimeRangeAndFeature $selectTimeRangeAndFeature)
  {
    $this->selectTimeRangeAndFeature = $selectTimeRangeAndFeature;
  }
  
  public function getSelectTimeRangeAndFeature()
  {
    return $this->selectTimeRangeAndFeature;
  }
}


class_alias(GoogleCloudAiplatformV1DeleteFeatureValuesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1DeleteFeatureValuesResponse');
