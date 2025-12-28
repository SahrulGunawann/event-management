<?php


namespace Google\Service\AIPlatformNotebooks;

class UpgradeHistoryEntry extends \Google\Model
{
  
  public const ACTION_ACTION_UNSPECIFIED = 'ACTION_UNSPECIFIED';
  
  public const ACTION_UPGRADE = 'UPGRADE';
  
  public const ACTION_ROLLBACK = 'ROLLBACK';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STARTED = 'STARTED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public $action;
  
  public $containerImage;
  
  public $createTime;
  
  public $framework;
  
  public $snapshot;
  
  public $state;
  
  public $targetVersion;
  
  public $version;
  
  public $vmImage;

  
  public function setAction($action)
  {
    $this->action = $action;
  }
  
  public function getAction()
  {
    return $this->action;
  }
  
  public function setContainerImage($containerImage)
  {
    $this->containerImage = $containerImage;
  }
  
  public function getContainerImage()
  {
    return $this->containerImage;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFramework($framework)
  {
    $this->framework = $framework;
  }
  
  public function getFramework()
  {
    return $this->framework;
  }
  
  public function setSnapshot($snapshot)
  {
    $this->snapshot = $snapshot;
  }
  
  public function getSnapshot()
  {
    return $this->snapshot;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTargetVersion($targetVersion)
  {
    $this->targetVersion = $targetVersion;
  }
  
  public function getTargetVersion()
  {
    return $this->targetVersion;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setVmImage($vmImage)
  {
    $this->vmImage = $vmImage;
  }
  
  public function getVmImage()
  {
    return $this->vmImage;
  }
}


class_alias(UpgradeHistoryEntry::class, 'Google_Service_AIPlatformNotebooks_UpgradeHistoryEntry');
