<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagEmbeddingModelConfigVertexPredictionEndpoint extends \Google\Model
{
  
  public $endpoint;
  
  public $model;
  
  public $modelVersionId;

  
  public function setEndpoint($endpoint)
  {
    $this->endpoint = $endpoint;
  }
  
  public function getEndpoint()
  {
    return $this->endpoint;
  }
  
  public function setModel($model)
  {
    $this->model = $model;
  }
  
  public function getModel()
  {
    return $this->model;
  }
  
  public function setModelVersionId($modelVersionId)
  {
    $this->modelVersionId = $modelVersionId;
  }
  
  public function getModelVersionId()
  {
    return $this->modelVersionId;
  }
}


class_alias(GoogleCloudAiplatformV1RagEmbeddingModelConfigVertexPredictionEndpoint::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagEmbeddingModelConfigVertexPredictionEndpoint');
