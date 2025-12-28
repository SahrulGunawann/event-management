<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteTombstoneMetadata extends \Google\Model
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


class_alias(AppsDynamiteTombstoneMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteTombstoneMetadata');
