<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1Retrieval extends \Google\Model
{
  
  public $disableAttribution;
  protected $externalApiType = GoogleCloudAiplatformV1ExternalApi::class;
  protected $externalApiDataType = '';
  protected $vertexAiSearchType = GoogleCloudAiplatformV1VertexAISearch::class;
  protected $vertexAiSearchDataType = '';
  protected $vertexRagStoreType = GoogleCloudAiplatformV1VertexRagStore::class;
  protected $vertexRagStoreDataType = '';

  
  public function setDisableAttribution($disableAttribution)
  {
    $this->disableAttribution = $disableAttribution;
  }
  
  public function getDisableAttribution()
  {
    return $this->disableAttribution;
  }
  
  public function setExternalApi(GoogleCloudAiplatformV1ExternalApi $externalApi)
  {
    $this->externalApi = $externalApi;
  }
  
  public function getExternalApi()
  {
    return $this->externalApi;
  }
  
  public function setVertexAiSearch(GoogleCloudAiplatformV1VertexAISearch $vertexAiSearch)
  {
    $this->vertexAiSearch = $vertexAiSearch;
  }
  
  public function getVertexAiSearch()
  {
    return $this->vertexAiSearch;
  }
  
  public function setVertexRagStore(GoogleCloudAiplatformV1VertexRagStore $vertexRagStore)
  {
    $this->vertexRagStore = $vertexRagStore;
  }
  
  public function getVertexRagStore()
  {
    return $this->vertexRagStore;
  }
}


class_alias(GoogleCloudAiplatformV1Retrieval::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1Retrieval');
