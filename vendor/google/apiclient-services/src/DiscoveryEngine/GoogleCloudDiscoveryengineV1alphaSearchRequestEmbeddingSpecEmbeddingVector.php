<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestEmbeddingSpecEmbeddingVector extends \Google\Collection
{
  protected $collection_key = 'vector';
  
  public $fieldPath;
  
  public $vector;

  
  public function setFieldPath($fieldPath)
  {
    $this->fieldPath = $fieldPath;
  }
  
  public function getFieldPath()
  {
    return $this->fieldPath;
  }
  
  public function setVector($vector)
  {
    $this->vector = $vector;
  }
  
  public function getVector()
  {
    return $this->vector;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestEmbeddingSpecEmbeddingVector::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestEmbeddingSpecEmbeddingVector');
