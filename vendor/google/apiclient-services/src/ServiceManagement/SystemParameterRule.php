<?php


namespace Google\Service\ServiceManagement;

class SystemParameterRule extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $parametersType = SystemParameter::class;
  protected $parametersDataType = 'array';
  
  public $selector;

  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setSelector($selector)
  {
    $this->selector = $selector;
  }
  
  public function getSelector()
  {
    return $this->selector;
  }
}


class_alias(SystemParameterRule::class, 'Google_Service_ServiceManagement_SystemParameterRule');
