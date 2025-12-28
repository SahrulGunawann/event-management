<?php


namespace Google\Service\Vault;

class HeldDriveQuery extends \Google\Model
{
  
  public $includeSharedDriveFiles;
  
  public $includeTeamDriveFiles;

  
  public function setIncludeSharedDriveFiles($includeSharedDriveFiles)
  {
    $this->includeSharedDriveFiles = $includeSharedDriveFiles;
  }
  
  public function getIncludeSharedDriveFiles()
  {
    return $this->includeSharedDriveFiles;
  }
  
  public function setIncludeTeamDriveFiles($includeTeamDriveFiles)
  {
    $this->includeTeamDriveFiles = $includeTeamDriveFiles;
  }
  
  public function getIncludeTeamDriveFiles()
  {
    return $this->includeTeamDriveFiles;
  }
}


class_alias(HeldDriveQuery::class, 'Google_Service_Vault_HeldDriveQuery');
