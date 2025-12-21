<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SearchNearestEntitiesRequest extends \Google\Model
{
  protected $queryType = GoogleCloudAiplatformV1NearestNeighborQuery::class;
  protected $queryDataType = '';
  
  public $returnFullEntity;

  
  public function setQuery(GoogleCloudAiplatformV1NearestNeighborQuery $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setReturnFullEntity($returnFullEntity)
  {
    $this->returnFullEntity = $returnFullEntity;
  }
  
  public function getReturnFullEntity()
  {
    return $this->returnFullEntity;
  }
}


class_alias(GoogleCloudAiplatformV1SearchNearestEntitiesRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SearchNearestEntitiesRequest');
