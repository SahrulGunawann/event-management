<?php


namespace Google\Service\MigrationCenterAPI;

class RegionPreferences extends \Google\Collection
{
  protected $collection_key = 'preferredRegions';
  
  public $preferredRegions;

  
  public function setPreferredRegions($preferredRegions)
  {
    $this->preferredRegions = $preferredRegions;
  }
  
  public function getPreferredRegions()
  {
    return $this->preferredRegions;
  }
}


class_alias(RegionPreferences::class, 'Google_Service_MigrationCenterAPI_RegionPreferences');
