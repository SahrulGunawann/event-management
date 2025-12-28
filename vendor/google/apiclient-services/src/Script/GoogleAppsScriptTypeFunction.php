<?php


namespace Google\Service\Script;

class GoogleAppsScriptTypeFunction extends \Google\Collection
{
  protected $collection_key = 'parameters';
  
  public $name;
  
  public $parameters;

  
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


class_alias(GoogleAppsScriptTypeFunction::class, 'Google_Service_Script_GoogleAppsScriptTypeFunction');
