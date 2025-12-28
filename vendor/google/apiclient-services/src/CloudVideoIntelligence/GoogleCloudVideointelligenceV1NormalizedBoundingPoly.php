<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1NormalizedBoundingPoly extends \Google\Collection
{
  protected $collection_key = 'vertices';
  protected $verticesType = GoogleCloudVideointelligenceV1NormalizedVertex::class;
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


class_alias(GoogleCloudVideointelligenceV1NormalizedBoundingPoly::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1NormalizedBoundingPoly');
