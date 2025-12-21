<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1VertexRagStore extends \Google\Collection
{
  protected $collection_key = 'ragResources';
  protected $ragResourcesType = GoogleCloudAiplatformV1VertexRagStoreRagResource::class;
  protected $ragResourcesDataType = 'array';
  protected $ragRetrievalConfigType = GoogleCloudAiplatformV1RagRetrievalConfig::class;
  protected $ragRetrievalConfigDataType = '';
  
  public $similarityTopK;
  
  public $vectorDistanceThreshold;

  
  public function setRagResources($ragResources)
  {
    $this->ragResources = $ragResources;
  }
  
  public function getRagResources()
  {
    return $this->ragResources;
  }
  
  public function setRagRetrievalConfig(GoogleCloudAiplatformV1RagRetrievalConfig $ragRetrievalConfig)
  {
    $this->ragRetrievalConfig = $ragRetrievalConfig;
  }
  
  public function getRagRetrievalConfig()
  {
    return $this->ragRetrievalConfig;
  }
  
  public function setSimilarityTopK($similarityTopK)
  {
    $this->similarityTopK = $similarityTopK;
  }
  
  public function getSimilarityTopK()
  {
    return $this->similarityTopK;
  }
  public function setVectorDistanceThreshold($vectorDistanceThreshold)
  {
    $this->vectorDistanceThreshold = $vectorDistanceThreshold;
  }
  public function getVectorDistanceThreshold()
  {
    return $this->vectorDistanceThreshold;
  }
}


class_alias(GoogleCloudAiplatformV1VertexRagStore::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1VertexRagStore');
