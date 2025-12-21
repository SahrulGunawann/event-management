<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1BoundingPoly extends \Google\Collection
{
  protected $collection_key = 'vertices';
  protected $verticesType = GoogleCloudDatalabelingV1beta1Vertex::class;
  protected $verticesDataType = 'array';

  
  public function setVertices($vertices)
  {
    $this->vertices = $vertices;
  }
  
  public function getVertices()
  {
    return $this->vertices;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1BoundingPoly::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1BoundingPoly');
