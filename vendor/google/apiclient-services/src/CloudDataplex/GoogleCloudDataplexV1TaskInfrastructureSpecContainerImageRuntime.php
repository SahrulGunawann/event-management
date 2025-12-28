<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1TaskInfrastructureSpecContainerImageRuntime extends \Google\Collection
{
  protected $collection_key = 'pythonPackages';
  
  public $image;
  
  public $javaJars;
  
  public $properties;
  
  public $pythonPackages;

  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setJavaJars($javaJars)
  {
    $this->javaJars = $javaJars;
  }
  
  public function getJavaJars()
  {
    return $this->javaJars;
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


class_alias(GoogleCloudDataplexV1TaskInfrastructureSpecContainerImageRuntime::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1TaskInfrastructureSpecContainerImageRuntime');
