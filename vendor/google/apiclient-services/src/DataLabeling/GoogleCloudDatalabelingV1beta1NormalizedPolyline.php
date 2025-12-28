<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1NormalizedPolyline extends \Google\Collection
{
  protected $collection_key = 'normalizedVertices';
  protected $normalizedVerticesType = GoogleCloudDatalabelingV1beta1NormalizedVertex::class;
  protected $normalizedVerticesDataType = 'array';

  
  public function setNormalizedVertices($normalizedVertices)
  {
    $this->normalizedVertices = $normalizedVertices;
  }
  
  public function getNormalizedVertices()
  {
    return $this->normalizedVertices;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1NormalizedPolyline::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1NormalizedPolyline');
