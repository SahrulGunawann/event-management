<?php


namespace Google\Service\BlockchainNodeEngine;

class GethDetails extends \Google\Model
{
  
  public const GARBAGE_COLLECTION_MODE_GARBAGE_COLLECTION_MODE_UNSPECIFIED = 'GARBAGE_COLLECTION_MODE_UNSPECIFIED';
  
  public const GARBAGE_COLLECTION_MODE_FULL = 'FULL';
  
  public const GARBAGE_COLLECTION_MODE_ARCHIVE = 'ARCHIVE';
  
  public $garbageCollectionMode;

  
  public function setGarbageCollectionMode($garbageCollectionMode)
  {
    $this->garbageCollectionMode = $garbageCollectionMode;
  }
  
  public function getGarbageCollectionMode()
  {
    return $this->garbageCollectionMode;
  }
}


class_alias(GethDetails::class, 'Google_Service_BlockchainNodeEngine_GethDetails');
