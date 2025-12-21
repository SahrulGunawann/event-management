<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SearchNearestEntitiesResponse extends \Google\Model
{
  protected $nearestNeighborsType = GoogleCloudAiplatformV1NearestNeighbors::class;
  protected $nearestNeighborsDataType = '';

  
  public function setNearestNeighbors(GoogleCloudAiplatformV1NearestNeighbors $nearestNeighbors)
  {
    $this->nearestNeighbors = $nearestNeighbors;
  }
  
  public function getNearestNeighbors()
  {
    return $this->nearestNeighbors;
  }
}


class_alias(GoogleCloudAiplatformV1SearchNearestEntitiesResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SearchNearestEntitiesResponse');
