<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3Form extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $parametersType = GoogleCloudDialogflowCxV3FormParameter::class;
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


class_alias(GoogleCloudDialogflowCxV3Form::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3Form');
