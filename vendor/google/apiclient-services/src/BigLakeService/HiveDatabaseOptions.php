<?php


namespace Google\Service\BigLakeService;

class HiveDatabaseOptions extends \Google\Model
{
  
  public $locationUri;
  
  public $parameters;

  
  public function setLocationUri($locationUri)
  {
    $this->locationUri = $locationUri;
  }
  
  public function getLocationUri()
  {
    return $this->locationUri;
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


class_alias(HiveDatabaseOptions::class, 'Google_Service_BigLakeService_HiveDatabaseOptions');
