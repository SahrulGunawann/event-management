<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PredictSchemata extends \Google\Model
{
  
  public $instanceSchemaUri;
  
  public $parametersSchemaUri;
  
  public $predictionSchemaUri;

  
  public function setInstanceSchemaUri($instanceSchemaUri)
  {
    $this->instanceSchemaUri = $instanceSchemaUri;
  }
  
  public function getInstanceSchemaUri()
  {
    return $this->instanceSchemaUri;
  }
  
  public function setParametersSchemaUri($parametersSchemaUri)
  {
    $this->parametersSchemaUri = $parametersSchemaUri;
  }
  
  public function getParametersSchemaUri()
  {
    return $this->parametersSchemaUri;
  }
  
  public function setPredictionSchemaUri($predictionSchemaUri)
  {
    $this->predictionSchemaUri = $predictionSchemaUri;
  }
  
  public function getPredictionSchemaUri()
  {
    return $this->predictionSchemaUri;
  }
}


class_alias(GoogleCloudAiplatformV1PredictSchemata::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PredictSchemata');
