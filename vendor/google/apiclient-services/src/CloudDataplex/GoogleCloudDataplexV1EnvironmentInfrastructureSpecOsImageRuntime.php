<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1EnvironmentInfrastructureSpecOsImageRuntime extends \Google\Collection
{
  protected $collection_key = 'pythonPackages';
  
  public $imageVersion;
  
  public $javaLibraries;
  
  public $properties;
  
  public $pythonPackages;

  
  public function setImageVersion($imageVersion)
  {
    $this->imageVersion = $imageVersion;
  }
  
  public function getImageVersion()
  {
    return $this->imageVersion;
  }
  
  public function setJavaLibraries($javaLibraries)
  {
    $this->javaLibraries = $javaLibraries;
  }
  
  public function getJavaLibraries()
  {
    return $this->javaLibraries;
  }
  
  public function setProperties($properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setPythonPackages($pythonPackages)
  {
    $this->pythonPackages = $pythonPackages;
  }
  
  public function getPythonPackages()
  {
    return $this->pythonPackages;
  }
}


class_alias(GoogleCloudDataplexV1EnvironmentInfrastructureSpecOsImageRuntime::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1EnvironmentInfrastructureSpecOsImageRuntime');
