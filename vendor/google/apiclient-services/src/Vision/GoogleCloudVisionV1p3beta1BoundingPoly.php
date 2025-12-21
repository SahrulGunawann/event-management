<?php


namespace Google\Service\Vision;

class GoogleCloudVisionV1p3beta1BoundingPoly extends \Google\Collection
{
  protected $collection_key = 'vertices';
  protected $normalizedVerticesType = GoogleCloudVisionV1p3beta1NormalizedVertex::class;
  protected $normalizedVerticesDataType = 'array';
  protected $verticesType = GoogleCloudVisionV1p3beta1Vertex::class;
  protected $verticesDataType = 'array';

  
  public function setNormalizedVertices($normalizedVertices)
  {
    $this->normalizedVertices = $normalizedVertices;
  }
  
  public function getNormalizedVertices()
  {
    return $this->normalizedVertices;
  }
  
  public function setVertices($vertices)
  {
    $this->vertices = $vertices;
  }
  
  public function getVertices()
  {
    return $this->vertices;
  }
}


class_alias(GoogleCloudVisionV1p3beta1BoundingPoly::class, 'Google_Service_Vision_GoogleCloudVisionV1p3beta1BoundingPoly');
