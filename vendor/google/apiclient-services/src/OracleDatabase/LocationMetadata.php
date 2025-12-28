<?php


namespace Google\Service\OracleDatabase;

class LocationMetadata extends \Google\Collection
{
  protected $collection_key = 'gcpOracleZones';
  
  public $gcpOracleZones;

  
  public function setGcpOracleZones($gcpOracleZones)
  {
    $this->gcpOracleZones = $gcpOracleZones;
  }
  
  public function getGcpOracleZones()
  {
    return $this->gcpOracleZones;
  }
}


class_alias(LocationMetadata::class, 'Google_Service_OracleDatabase_LocationMetadata');
