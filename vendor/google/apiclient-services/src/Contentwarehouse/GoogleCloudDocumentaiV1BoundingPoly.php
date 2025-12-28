<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudDocumentaiV1BoundingPoly extends \Google\Collection
{
  protected $collection_key = 'vertices';
  protected $normalizedVerticesType = GoogleCloudDocumentaiV1NormalizedVertex::class;
  protected $normalizedVerticesDataType = 'array';
  protected $verticesType = GoogleCloudDocumentaiV1Vertex::class;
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


class_alias(GoogleCloudDocumentaiV1BoundingPoly::class, 'Google_Service_Contentwarehouse_GoogleCloudDocumentaiV1BoundingPoly');
