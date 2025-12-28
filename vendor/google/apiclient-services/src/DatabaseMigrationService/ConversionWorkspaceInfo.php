<?php


namespace Google\Service\DatabaseMigrationService;

class ConversionWorkspaceInfo extends \Google\Model
{
  
  public $commitId;
  
  public $name;

  
  public function setCommitId($commitId)
  {
    $this->commitId = $commitId;
  }
  
  public function getCommitId()
  {
    return $this->commitId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ConversionWorkspaceInfo::class, 'Google_Service_DatabaseMigrationService_ConversionWorkspaceInfo');
