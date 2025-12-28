<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1StreamingPredictRequest extends \Google\Collection
{
  protected $collection_key = 'inputs';
  protected $inputsType = GoogleCloudAiplatformV1Tensor::class;
  protected $inputsDataType = 'array';
  protected $parametersType = GoogleCloudAiplatformV1Tensor::class;
  protected $parametersDataType = '';

  
  public function setInputs($inputs)
  {
    $this->inputs = $inputs;
  }
  
  public function getInputs()
  {
    return $this->inputs;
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


class_alias(GoogleCloudAiplatformV1StreamingPredictRequest::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1StreamingPredictRequest');
