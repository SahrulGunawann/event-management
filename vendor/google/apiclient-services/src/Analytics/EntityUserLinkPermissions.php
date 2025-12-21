<?php


namespace Google\Service\Analytics;

class EntityUserLinkPermissions extends \Google\Collection
{
  protected $collection_key = 'local';
  
  public $effective;
  
  public $local;

  
  public function setEffective($effective)
  {
    $this->effective = $effective;
  }
  
  public function getEffective()
  {
    return $this->effective;
  }
  
  public function setLocal($local)
  {
    $this->local = $local;
  }
  
  public function getLocal()
  {
    return $this->local;
  }
}


class_alias(EntityUserLinkPermissions::class, 'Google_Service_Analytics_EntityUserLinkPermissions');
