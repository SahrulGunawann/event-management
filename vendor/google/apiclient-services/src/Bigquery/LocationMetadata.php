<?php


namespace Google\Service\Bigquery;

class LocationMetadata extends \Google\Model
{
  
  public $legacyLocationId;

  
  public function setLegacyLocationId($legacyLocationId)
  {
    $this->legacyLocationId = $legacyLocationId;
  }
  
  public function getLegacyLocationId()
  {
    return $this->legacyLocationId;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_Bigquery_LocationMetadata');
