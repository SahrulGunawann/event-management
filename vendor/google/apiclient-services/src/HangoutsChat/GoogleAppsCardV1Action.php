<?php


namespace Google\Service\HangoutsChat;

class GoogleAppsCardV1Action extends \Google\Collection
{
  
  public const INTERACTION_INTERACTION_UNSPECIFIED = 'INTERACTION_UNSPECIFIED';
  
  public const INTERACTION_OPEN_DIALOG = 'OPEN_DIALOG';
  
  public const LOAD_INDICATOR_SPINNER = 'SPINNER';
  
  public const LOAD_INDICATOR_NONE = 'NONE';
  protected $collection_key = 'requiredWidgets';
  
  public $allWidgetsAreRequired;
  
  public $function;
  
  public $interaction;
  
  public $loadIndicator;
  protected $parametersType = GoogleAppsCardV1ActionParameter::class;
  protected $parametersDataType = 'array';
  
  public $persistValues;
  
  public $requiredWidgets;

  
  public function setAllWidgetsAreRequired($allWidgetsAreRequired)
  {
    $this->allWidgetsAreRequired = $allWidgetsAreRequired;
  }
  
  public function getAllWidgetsAreRequired()
  {
    return $this->allWidgetsAreRequired;
  }
  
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
  
  public function setPersistValues($persistValues)
  {
    $this->persistValues = $persistValues;
  }
  
  public function getPersistValues()
  {
    return $this->persistValues;
  }
  
  public function setRequiredWidgets($requiredWidgets)
  {
    $this->requiredWidgets = $requiredWidgets;
  }
  
  public function getRequiredWidgets()
  {
    return $this->requiredWidgets;
  }
}


class_alias(GoogleAppsCardV1Action::class, 'Google_Service_HangoutsChat_GoogleAppsCardV1Action');
