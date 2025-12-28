<?php


namespace Google\Service\SaaSServiceManagement;

class ReleaseRequirements extends \Google\Collection
{
  protected $collection_key = 'upgradeableFromReleases';
  
  public $upgradeableFromReleases;

  
  public function setUpgradeableFromReleases($upgradeableFromReleases)
  {
    $this->upgradeableFromReleases = $upgradeableFromReleases;
  }
  
  public function getUpgradeableFromReleases()
  {
    return $this->upgradeableFromReleases;
  }
}


class_alias(ReleaseRequirements::class, 'Google_Service_SaaSServiceManagement_ReleaseRequirements');
