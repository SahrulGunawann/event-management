<?php


namespace Google\Service\FirebaseRules;

class Metadata extends \Google\Collection
{
  protected $collection_key = 'services';
  
  public $services;

  
  public function setServices($services)
  {
    $this->services = $services;
  }
  
  public function getServices()
  {
    return $this->services;
  }
}


class_alias(Metadata::class, 'Google_Service_FirebaseRules_Metadata');
