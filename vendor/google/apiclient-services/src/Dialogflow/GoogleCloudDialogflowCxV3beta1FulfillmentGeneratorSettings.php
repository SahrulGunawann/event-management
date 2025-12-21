<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1FulfillmentGeneratorSettings extends \Google\Model
{
  
  public $generator;
  
  public $inputParameters;
  
  public $outputParameter;

  
  public function setGenerator($generator)
  {
    $this->generator = $generator;
  }
  
  public function getGenerator()
  {
    return $this->generator;
  }
  
  public function setInputParameters($inputParameters)
  {
    $this->inputParameters = $inputParameters;
  }
  
  public function getInputParameters()
  {
    return $this->inputParameters;
  }
  
  public function setOutputParameter($outputParameter)
  {
    $this->outputParameter = $outputParameter;
  }
  
  public function getOutputParameter()
  {
    return $this->outputParameter;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1FulfillmentGeneratorSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1FulfillmentGeneratorSettings');
