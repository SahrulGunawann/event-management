<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaSearchRequestEmbeddingSpec extends \Google\Collection
{
  protected $collection_key = 'embeddingVectors';
  protected $embeddingVectorsType = GoogleCloudDiscoveryengineV1alphaSearchRequestEmbeddingSpecEmbeddingVector::class;
  protected $embeddingVectorsDataType = 'array';

  
  public function setEmbeddingVectors($embeddingVectors)
  {
    $this->embeddingVectors = $embeddingVectors;
  }
  
  public function getEmbeddingVectors()
  {
    return $this->embeddingVectors;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaSearchRequestEmbeddingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaSearchRequestEmbeddingSpec');
