<?php


namespace Google\Service\GameServices;

class RealmSelector extends \Google\Collection
{
  protected $collection_key = 'realms';
  
  public $realms;

  
  public function setRealms($realms)
  {
    $this->realms = $realms;
  }
  
  public function getRealms()
  {
    return $this->realms;
  }
}


class_alias(RealmSelector::class, 'Google_Service_GameServices_RealmSelector');
