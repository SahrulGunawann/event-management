<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedAction extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $function;
  
  public $interaction;
  
  public $loadIndicator;
  protected $parametersType = AppsDynamiteSharedActionActionParameter::class;
  protected $parametersDataType = 'array';
  public $parameters;

  
  public function setFunction($function)
  {
    $this->function = $function;
  }
  
  public function getFunction()
  {
    return $this->function;
  }
  
  public function setInteraction($interaction)
  {
    $this->interaction = $interaction;
  }
  
  public function getInteraction()
  {
    return $this->interaction;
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
}


class_alias(AppsDynamiteSharedAction::class, 'Google_Service_CloudSearch_AppsDynamiteSharedAction');
