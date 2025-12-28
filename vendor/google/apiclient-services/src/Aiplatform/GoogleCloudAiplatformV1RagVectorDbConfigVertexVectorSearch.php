<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagVectorDbConfigVertexVectorSearch extends \Google\Model
{
  
  public $index;
  
  public $indexEndpoint;

  
  public function setIndex($index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
  
  public function setIndexEndpoint($indexEndpoint)
  {
    $this->indexEndpoint = $indexEndpoint;
  }
  
  public function getIndexEndpoint()
  {
    return $this->indexEndpoint;
  }
}


class_alias(GoogleCloudAiplatformV1RagVectorDbConfigVertexVectorSearch::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagVectorDbConfigVertexVectorSearch');
