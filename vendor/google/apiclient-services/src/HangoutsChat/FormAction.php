<?php


namespace Google\Service\HangoutsChat;

class FormAction extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $actionMethodName;
  protected $parametersType = ActionParameter::class;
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


class_alias(FormAction::class, 'Google_Service_HangoutsChat_FormAction');
