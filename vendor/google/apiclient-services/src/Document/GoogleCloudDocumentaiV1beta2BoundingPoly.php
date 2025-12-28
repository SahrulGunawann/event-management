<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta2BoundingPoly extends \Google\Collection
{
  protected $collection_key = 'vertices';
  protected $normalizedVerticesType = GoogleCloudDocumentaiV1beta2NormalizedVertex::class;
  protected $normalizedVerticesDataType = 'array';
  protected $verticesType = GoogleCloudDocumentaiV1beta2Vertex::class;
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


class_alias(GoogleCloudDocumentaiV1beta2BoundingPoly::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta2BoundingPoly');
