<?php


namespace Google\Service\Vision;

class BoundingPoly extends \Google\Collection
{
  protected $collection_key = 'vertices';
  protected $normalizedVerticesType = NormalizedVertex::class;
  protected $normalizedVerticesDataType = 'array';
  protected $verticesType = Vertex::class;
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


class_alias(BoundingPoly::class, 'Google_Service_Vision_BoundingPoly');
