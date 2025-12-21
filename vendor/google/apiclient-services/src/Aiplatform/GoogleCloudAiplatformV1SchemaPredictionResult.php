<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaPredictionResult extends \Google\Model
{
  protected $errorType = GoogleCloudAiplatformV1SchemaPredictionResultError::class;
  protected $errorDataType = '';
  
  public $instance;
  
  public $key;
  
  public $prediction;

  
  public function setError(GoogleCloudAiplatformV1SchemaPredictionResultError $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setInstance($instance)
  {
    $this->instance = $instance;
  }
  
  public function getInstance()
  {
    return $this->instance;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setPrediction($prediction)
  {
    $this->prediction = $prediction;
  }
  
  public function getPrediction()
  {
    return $this->prediction;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaPredictionResult::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaPredictionResult');
