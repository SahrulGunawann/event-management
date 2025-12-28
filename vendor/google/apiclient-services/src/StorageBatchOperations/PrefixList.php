<?php


namespace Google\Service\StorageBatchOperations;

class PrefixList extends \Google\Collection
{
  protected $collection_key = 'includedObjectPrefixes';
  
  public $includedObjectPrefixes;

  
  public function setIncludedObjectPrefixes($includedObjectPrefixes)
  {
    $this->includedObjectPrefixes = $includedObjectPrefixes;
  }
  
  public function getIncludedObjectPrefixes()
  {
    return $this->includedObjectPrefixes;
  }
}


class_alias(PrefixList::class, 'Google_Service_StorageBatchOperations_PrefixList');
