<?php


namespace Google\Service\CloudHealthcare;

class Resources extends \Google\Collection
{
  protected $collection_key = 'resources';
  
  public $resources;

  
  public function setResources($resources)
  {
    $this->resources = $resources;
  }
  
  public function getResources()
  {
    return $this->resources;
  }
}


class_alias(Resources::class, 'Google_Service_CloudHealthcare_Resources');
