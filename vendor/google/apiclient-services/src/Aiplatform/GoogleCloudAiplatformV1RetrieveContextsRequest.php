<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RetrieveContextsRequest extends \Google\Model
{
  protected $queryType = GoogleCloudAiplatformV1RagQuery::class;
  protected $queryDataType = '';
  protected $vertexRagStoreType = GoogleCloudAiplatformV1RetrieveContextsRequestVertexRagStore::class;
  protected $vertexRagStoreDataType = '';

  
  public function setQuery(GoogleCloudAiplatformV1RagQuery $query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setVertexRagStore(GoogleCloudAiplatformV1RetrieveContextsRequestVertexRagStore $vertexRagStore)
  {
    $this->vertexRagStore = $vertexRagStore;
  }
  
  public function getVertexRagStore()
  {
    return $this->vertexRagStore;
  }
}


class_alias(GoogleCloudAiplatformV1RetrieveContextsRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RetrieveContextsRequest');
