<?php


namespace Google\Service\Fitness;

class Application extends \Google\Model
{
  
  public $detailsUrl;
  
  public $name;
  
  public $packageName;
  
  public $version;

  
  public function setDetailsUrl($detailsUrl)
  {
    $this->detailsUrl = $detailsUrl;
  }
  
  public function getDetailsUrl()
  {
    return $this->detailsUrl;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Application::class, 'Google_Service_Fitness_Application');
