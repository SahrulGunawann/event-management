<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1NearestNeighbors extends \Google\Collection
{
  protected $collection_key = 'neighbors';
  protected $neighborsType = GoogleCloudAiplatformV1NearestNeighborsNeighbor::class;
  protected $neighborsDataType = 'array';

  
  public function setNeighbors($neighbors)
  {
    $this->neighbors = $neighbors;
  }
  
  public function getNeighbors()
  {
    return $this->neighbors;
  }
}


class_alias(GoogleCloudAiplatformV1NearestNeighbors::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1NearestNeighbors');
