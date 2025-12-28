<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagVectorDbConfig extends \Google\Model
{
  protected $apiAuthType = GoogleCloudAiplatformV1ApiAuth::class;
  protected $apiAuthDataType = '';
  protected $pineconeType = GoogleCloudAiplatformV1RagVectorDbConfigPinecone::class;
  protected $pineconeDataType = '';
  protected $ragEmbeddingModelConfigType = GoogleCloudAiplatformV1RagEmbeddingModelConfig::class;
  protected $ragEmbeddingModelConfigDataType = '';
  protected $ragManagedDbType = GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDb::class;
  protected $ragManagedDbDataType = '';
  protected $vertexVectorSearchType = GoogleCloudAiplatformV1RagVectorDbConfigVertexVectorSearch::class;
  protected $vertexVectorSearchDataType = '';

  
  public function setApiAuth(GoogleCloudAiplatformV1ApiAuth $apiAuth)
  {
    $this->apiAuth = $apiAuth;
  }
  
  public function getApiAuth()
  {
    return $this->apiAuth;
  }
  
  public function setPinecone(GoogleCloudAiplatformV1RagVectorDbConfigPinecone $pinecone)
  {
    $this->pinecone = $pinecone;
  }
  
  public function getPinecone()
  {
    return $this->pinecone;
  }
  
  public function setRagEmbeddingModelConfig(GoogleCloudAiplatformV1RagEmbeddingModelConfig $ragEmbeddingModelConfig)
  {
    $this->ragEmbeddingModelConfig = $ragEmbeddingModelConfig;
  }
  
  public function getRagEmbeddingModelConfig()
  {
    return $this->ragEmbeddingModelConfig;
  }
  
  public function setRagManagedDb(GoogleCloudAiplatformV1RagVectorDbConfigRagManagedDb $ragManagedDb)
  {
    $this->ragManagedDb = $ragManagedDb;
  }
  
  public function getRagManagedDb()
  {
    return $this->ragManagedDb;
  }
  
  public function setVertexVectorSearch(GoogleCloudAiplatformV1RagVectorDbConfigVertexVectorSearch $vertexVectorSearch)
  {
    $this->vertexVectorSearch = $vertexVectorSearch;
  }
  
  public function getVertexVectorSearch()
  {
    return $this->vertexVectorSearch;
  }
}


class_alias(GoogleCloudAiplatformV1RagVectorDbConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagVectorDbConfig');
