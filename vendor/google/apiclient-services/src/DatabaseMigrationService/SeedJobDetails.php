<?php


namespace Google\Service\DatabaseMigrationService;

class SeedJobDetails extends \Google\Model
{
  
  public $connectionProfile;

  
  public function setConnectionProfile($connectionProfile)
  {
    $this->connectionProfile = $connectionProfile;
  }
  
  public function getConnectionProfile()
  {
    return $this->connectionProfile;
  }
}


class_alias(SeedJobDetails::class, 'Google_Service_DatabaseMigrationService_SeedJobDetails');
