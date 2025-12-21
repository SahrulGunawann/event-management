<?php


namespace Google\Service\ContainerAnalysis;

class Recipe extends \Google\Collection
{
  protected $collection_key = 'environment';
  
  public $arguments;
  
  public $definedInMaterial;
  
  public $entryPoint;
  
  public $environment;
  
  public $type;

  
  public function setArguments($arguments)
  {
    $this->arguments = $arguments;
  }
  
  public function getArguments()
  {
    return $this->arguments;
  }
  
  public function setDefinedInMaterial($definedInMaterial)
  {
    $this->definedInMaterial = $definedInMaterial;
  }
  
  public function getDefinedInMaterial()
  {
    return $this->definedInMaterial;
  }
  
  public function setEntryPoint($entryPoint)
  {
    $this->entryPoint = $entryPoint;
  }
  
  public function getEntryPoint()
  {
    return $this->entryPoint;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(Recipe::class, 'Google_Service_ContainerAnalysis_Recipe');
