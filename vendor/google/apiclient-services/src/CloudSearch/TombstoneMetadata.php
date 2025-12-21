<?php


namespace Google\Service\CloudSearch;

class TombstoneMetadata extends \Google\Model
{
  
  public $tombstoneType;

  
  public function setTombstoneType($tombstoneType)
  {
    $this->tombstoneType = $tombstoneType;
  }
  
  public function getTombstoneType()
  {
    return $this->tombstoneType;
  }
}


class_alias(TombstoneMetadata::class, 'Google_Service_CloudSearch_TombstoneMetadata');
