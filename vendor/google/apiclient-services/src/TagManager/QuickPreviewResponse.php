<?php


namespace Google\Service\TagManager;

class QuickPreviewResponse extends \Google\Model
{
  
  public $compilerError;
  protected $containerVersionType = ContainerVersion::class;
  protected $containerVersionDataType = '';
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
  
  public function setSyncStatus(SyncStatus $syncStatus)
  {
    $this->syncStatus = $syncStatus;
  }
  
  public function getSyncStatus()
  {
    return $this->syncStatus;
  }
}


class_alias(QuickPreviewResponse::class, 'Google_Service_TagManager_QuickPreviewResponse');
