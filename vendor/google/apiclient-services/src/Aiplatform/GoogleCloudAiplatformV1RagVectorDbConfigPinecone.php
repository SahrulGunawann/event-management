<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagVectorDbConfigPinecone extends \Google\Model
{
  
  public $indexName;

  
  public function setIndexName($indexName)
  {
    $this->indexName = $indexName;
  }
  
  public function getIndexName()
  {
    return $this->indexName;
  }
}


class_alias(GoogleCloudAiplatformV1RagVectorDbConfigPinecone::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagVectorDbConfigPinecone');
