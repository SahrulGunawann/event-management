<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StreamingPredictResponse extends \Google\Collection
{
  protected $collection_key = 'outputs';
  protected $outputsType = GoogleCloudAiplatformV1Tensor::class;
  protected $outputsDataType = 'array';
  protected $parametersType = GoogleCloudAiplatformV1Tensor::class;
  protected $parametersDataType = '';

  
  public function setOutputs($outputs)
  {
    $this->outputs = $outputs;
  }
  
  public function getOutputs()
  {
    return $this->outputs;
  }
  
  public function setParameters(GoogleCloudAiplatformV1Tensor $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudAiplatformV1StreamingPredictResponse::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StreamingPredictResponse');
