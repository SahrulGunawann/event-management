<?php


namespace Google\Service\DatabaseMigrationService;

class CommitConversionWorkspaceRequest extends \Google\Model
{
  
  public $commitName;

  
  public function setCommitName($commitName)
  {
    $this->commitName = $commitName;
  }
  
  public function getCommitName()
  {
    return $this->commitName;
  }
}


class_alias(CommitConversionWorkspaceRequest::class, 'Google_Service_DatabaseMigrationService_CommitConversionWorkspaceRequest');
