<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrieveContextsRequestVertexRagStore extends \Google\Collection
{
  protected $collection_key = 'ragResources';
  protected $ragResourcesType = GoogleCloudAiplatformV1RetrieveContextsRequestVertexRagStoreRagResource::class;
  protected $ragResourcesDataType = 'array';
  
  public $vectorDistanceThreshold;

  
  public function setRagResources($ragResources)
  {
    $this->ragResources = $ragResources;
  }
  
  public function getRagResources()
  {
    return $this->ragResources;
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


class_alias(GoogleCloudAiplatformV1RetrieveContextsRequestVertexRagStore::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrieveContextsRequestVertexRagStore');
