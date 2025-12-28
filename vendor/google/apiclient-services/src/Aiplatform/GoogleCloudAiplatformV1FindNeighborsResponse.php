<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FindNeighborsResponse extends \Google\Collection
{
  protected $collection_key = 'nearestNeighbors';
  protected $nearestNeighborsType = GoogleCloudAiplatformV1FindNeighborsResponseNearestNeighbors::class;
  protected $nearestNeighborsDataType = 'array';

  
  public function setNearestNeighbors($nearestNeighbors)
  {
    $this->nearestNeighbors = $nearestNeighbors;
  }
  
  public function getNearestNeighbors()
  {
    return $this->nearestNeighbors;
  }
}


class_alias(GoogleCloudAiplatformV1FindNeighborsResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FindNeighborsResponse');
