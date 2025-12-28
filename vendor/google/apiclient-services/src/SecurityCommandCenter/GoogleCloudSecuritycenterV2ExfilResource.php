<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ExfilResource extends \Google\Collection
{
  protected $collection_key = 'components';
  
  public $components;
  
  public $name;

  
  public function setComponents($components)
  {
    $this->components = $components;
  }
  
  public function getComponents()
  {
    return $this->components;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudSecuritycenterV2ExfilResource::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ExfilResource');
