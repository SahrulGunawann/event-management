<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NearestNeighborsNeighbor extends \Google\Model
{
  
  public $distance;
  
  public $entityId;
  protected $entityKeyValuesType = GoogleCloudAiplatformV1FetchFeatureValuesResponse::class;
  protected $entityKeyValuesDataType = '';

  public function setDistance($distance)
  {
    $this->distance = $distance;
  }
  public function getDistance()
  {
    return $this->distance;
  }
  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
  
  public function setEntityKeyValues(GoogleCloudAiplatformV1FetchFeatureValuesResponse $entityKeyValues)
  {
    $this->entityKeyValues = $entityKeyValues;
  }
  
  public function getEntityKeyValues()
  {
    return $this->entityKeyValues;
  }
}


class_alias(GoogleCloudAiplatformV1NearestNeighborsNeighbor::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NearestNeighborsNeighbor');
