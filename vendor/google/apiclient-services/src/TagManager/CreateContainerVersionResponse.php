<?php


namespace Google\Service\TagManager;

class CreateContainerVersionResponse extends \Google\Model
{
  
  public $compilerError;
  protected $containerVersionType = ContainerVersion::class;
  protected $containerVersionDataType = '';
  
  public $newWorkspacePath;
  protected $syncStatusType = SyncStatus::class;
  protected $syncStatusDataType = '';

  
  public function setCompilerError($compilerError)
  {
    $this->compilerError = $compilerError;
  }
  
  public function getCompilerError()
  {
    return $this->compilerError;
  }
  
  public function setContainerVersion(ContainerVersion $containerVersion)
  {
    $this->containerVersion = $containerVersion;
  }
  
  public function getContainerVersion()
  {
    return $this->containerVersion;
  }
  
  public function setNewWorkspacePath($newWorkspacePath)
  {
    $this->newWorkspacePath = $newWorkspacePath;
  }
  
  public function getNewWorkspacePath()
  {
    return $this->newWorkspacePath;
  }
  
  public function setSyncStatus(SyncStatus $syncStatus)
  {
    $this->syncStatus = $syncStatus;
  }
  
  public function getSyncStatus()
  {
    return $this->syncStatus;
  }
}


class_alias(CreateContainerVersionResponse::class, 'Google_Service_TagManager_CreateContainerVersionResponse');
