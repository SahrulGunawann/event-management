<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1EventInput extends \Google\Model
{
  
  public $languageCode;
  
  public $name;
  
  public $parameters;

  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(GoogleCloudDialogflowV2beta1EventInput::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1EventInput');
