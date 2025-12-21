<?php


namespace Google\Service\CloudSearch;

class GoogleChatV1WidgetMarkupFormAction extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $actionMethodName;
  protected $parametersType = GoogleChatV1WidgetMarkupFormActionActionParameter::class;
  protected $parametersDataType = 'array';

  
  public function setActionMethodName($actionMethodName)
  {
    $this->actionMethodName = $actionMethodName;
  }
  
  public function getActionMethodName()
  {
    return $this->actionMethodName;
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


class_alias(GoogleChatV1WidgetMarkupFormAction::class, 'Google_Service_CloudSearch_GoogleChatV1WidgetMarkupFormAction');
