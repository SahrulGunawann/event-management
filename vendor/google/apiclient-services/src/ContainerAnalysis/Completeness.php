<?php


namespace Google\Service\ContainerAnalysis;

class Completeness extends \Google\Model
{
  
  public $arguments;
  
  public $environment;
  
  public $materials;

  
  public function setArguments($arguments)
  {
    $this->arguments = $arguments;
  }
  
  public function getArguments()
  {
    return $this->arguments;
  }
  
  public function setEnvironment($environment)
  {
    $this->environment = $environment;
  }
  
  public function getEnvironment()
  {
    return $this->environment;
  }
  
  public function setMaterials($materials)
  {
    $this->materials = $materials;
  }
  
  public function getMaterials()
  {
    return $this->materials;
  }
}


class_alias(Completeness::class, 'Google_Service_ContainerAnalysis_Completeness');
