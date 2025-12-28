<?php


namespace Google\Service\Pubsub;

class MessageStoragePolicy extends \Google\Collection
{
  protected $collection_key = 'allowedPersistenceRegions';
  
  public $allowedPersistenceRegions;
  
  public $enforceInTransit;

  
  public function setAllowedPersistenceRegions($allowedPersistenceRegions)
  {
    $this->allowedPersistenceRegions = $allowedPersistenceRegions;
  }
  
  public function getAllowedPersistenceRegions()
  {
    return $this->allowedPersistenceRegions;
  }
  
  public function setEnforceInTransit($enforceInTransit)
  {
    $this->enforceInTransit = $enforceInTransit;
  }
  
  public function getEnforceInTransit()
  {
    return $this->enforceInTransit;
  }
}


class_alias(MessageStoragePolicy::class, 'Google_Service_Pubsub_MessageStoragePolicy');
