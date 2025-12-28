<?php


namespace Google\Service\CloudSearch;

class FormAction extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $actionMethodName;
  
  public $loadIndicator;
  protected $parametersType = ActionParameter::class;
  protected $parametersDataType = 'array';
  
  public $persistValues;

  
  public function setActionMethodName($actionMethodName)
  {
    $this->actionMethodName = $actionMethodName;
  }
  
  public function getActionMethodName()
  {
    return $this->actionMethodName;
  }
  
  public function setLoadIndicator($loadIndicator)
  {
    $this->loadIndicator = $loadIndicator;
  }
  
  public function getLoadIndicator()
  {
    return $this->loadIndicator;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPersistValues($persistValues)
  {
    $this->persistValues = $persistValues;
  }
  
  public function getPersistValues()
  {
    return $this->persistValues;
  }
}


class_alias(FormAction::class, 'Google_Service_CloudSearch_FormAction');
