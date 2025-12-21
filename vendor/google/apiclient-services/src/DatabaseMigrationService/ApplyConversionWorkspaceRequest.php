<?php


namespace Google\Service\DatabaseMigrationService;

class ApplyConversionWorkspaceRequest extends \Google\Model
{
  
  public $autoCommit;
  
  public $connectionProfile;
  
  public $dryRun;
  
  public $filter;

  
  public function setAutoCommit($autoCommit)
  {
    $this->autoCommit = $autoCommit;
  }
  
  public function getAutoCommit()
  {
    return $this->autoCommit;
  }
  
  public function setConnectionProfile($connectionProfile)
  {
    $this->connectionProfile = $connectionProfile;
  }
  
  public function getConnectionProfile()
  {
    return $this->connectionProfile;
  }
  
  public function setDryRun($dryRun)
  {
    $this->dryRun = $dryRun;
  }
  
  public function getDryRun()
  {
    return $this->dryRun;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
}


class_alias(ApplyConversionWorkspaceRequest::class, 'Google_Service_DatabaseMigrationService_ApplyConversionWorkspaceRequest');
