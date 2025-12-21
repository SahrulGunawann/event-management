<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagEmbeddingModelConfig extends \Google\Model
{
  protected $vertexPredictionEndpointType = GoogleCloudAiplatformV1RagEmbeddingModelConfigVertexPredictionEndpoint::class;
  protected $vertexPredictionEndpointDataType = '';

  
  public function setVertexPredictionEndpoint(GoogleCloudAiplatformV1RagEmbeddingModelConfigVertexPredictionEndpoint $vertexPredictionEndpoint)
  {
    $this->vertexPredictionEndpoint = $vertexPredictionEndpoint;
  }
  
  public function getVertexPredictionEndpoint()
  {
    return $this->vertexPredictionEndpoint;
  }
}


class_alias(GoogleCloudAiplatformV1RagEmbeddingModelConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagEmbeddingModelConfig');
