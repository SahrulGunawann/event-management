<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaSearchRequestEmbeddingSpec extends \Google\Collection
{
  protected $collection_key = 'embeddingVectors';
  protected $embeddingVectorsType = GoogleCloudDiscoveryengineV1betaSearchRequestEmbeddingSpecEmbeddingVector::class;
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


class_alias(GoogleCloudDiscoveryengineV1betaSearchRequestEmbeddingSpec::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaSearchRequestEmbeddingSpec');
