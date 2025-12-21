<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1Form extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $parametersType = GoogleCloudDialogflowCxV3beta1FormParameter::class;
  protected $parametersDataType = 'array';

  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1Form::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1Form');
