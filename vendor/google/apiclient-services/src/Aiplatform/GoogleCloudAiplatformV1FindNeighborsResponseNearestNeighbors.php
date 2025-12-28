<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FindNeighborsResponseNearestNeighbors extends \Google\Collection
{
  protected $collection_key = 'neighbors';
  
  public $id;
  protected $neighborsType = GoogleCloudAiplatformV1FindNeighborsResponseNeighbor::class;
  protected $neighborsDataType = 'array';

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setNeighbors($neighbors)
  {
    $this->neighbors = $neighbors;
  }
  
  public function getNeighbors()
  {
    return $this->neighbors;
  }
}


class_alias(GoogleCloudAiplatformV1FindNeighborsResponseNearestNeighbors::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FindNeighborsResponseNearestNeighbors');
