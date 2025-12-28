<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p3beta1NormalizedBoundingPoly extends \Google\Collection
{
  protected $collection_key = 'vertices';
  protected $verticesType = GoogleCloudVideointelligenceV1p3beta1NormalizedVertex::class;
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


class_alias(GoogleCloudVideointelligenceV1p3beta1NormalizedBoundingPoly::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p3beta1NormalizedBoundingPoly');
