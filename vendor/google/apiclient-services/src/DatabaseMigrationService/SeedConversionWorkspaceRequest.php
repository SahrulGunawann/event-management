<?php


namespace Google\Service\DatabaseMigrationService;

class SeedConversionWorkspaceRequest extends \Google\Model
{
  
  public $autoCommit;
  
  public $destinationConnectionProfile;
  
  public $sourceConnectionProfile;

  
  public function setAutoCommit($autoCommit)
  {
    $this->autoCommit = $autoCommit;
  }
  
  public function getAutoCommit()
  {
    return $this->autoCommit;
  }
  
  public function setDestinationConnectionProfile($destinationConnectionProfile)
  {
    $this->destinationConnectionProfile = $destinationConnectionProfile;
  }
  
  public function getDestinationConnectionProfile()
  {
    return $this->destinationConnectionProfile;
  }
  
  public function setSourceConnectionProfile($sourceConnectionProfile)
  {
    $this->sourceConnectionProfile = $sourceConnectionProfile;
  }
  
  public function getSourceConnectionProfile()
  {
    return $this->sourceConnectionProfile;
  }
}


class_alias(SeedConversionWorkspaceRequest::class, 'Google_Service_DatabaseMigrationService_SeedConversionWorkspaceRequest');
