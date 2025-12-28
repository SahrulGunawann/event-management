<?php


namespace Google\Service\AIPlatformNotebooks;

class RuntimeSoftwareConfig extends \Google\Collection
{
  protected $collection_key = 'kernels';
  
  public $customGpuDriverPath;
  
  public $disableTerminal;
  
  public $enableHealthMonitoring;
  
  public $idleShutdown;
  
  public $idleShutdownTimeout;
  
  public $installGpuDriver;
  protected $kernelsType = ContainerImage::class;
  protected $kernelsDataType = 'array';
  public $kernels = [];
  
  public $notebookUpgradeSchedule;
  
  public $postStartupScript;
  
  public $postStartupScriptBehavior;
  
  public $upgradeable;
  
  public $version;

  
  public function setCustomGpuDriverPath($customGpuDriverPath)
  {
    $this->customGpuDriverPath = $customGpuDriverPath;
  }
  
  public function getCustomGpuDriverPath()
  {
    return $this->customGpuDriverPath;
  }
  
  public function setDisableTerminal($disableTerminal)
  {
    $this->disableTerminal = $disableTerminal;
  }
  
  public function getDisableTerminal()
  {
    return $this->disableTerminal;
  }
  
  public function setEnableHealthMonitoring($enableHealthMonitoring)
  {
    $this->enableHealthMonitoring = $enableHealthMonitoring;
  }
  
  public function getEnableHealthMonitoring()
  {
    return $this->enableHealthMonitoring;
  }
  
  public function setIdleShutdown($idleShutdown)
  {
    $this->idleShutdown = $idleShutdown;
  }
  
  public function getIdleShutdown()
  {
    return $this->idleShutdown;
  }
  
  public function setIdleShutdownTimeout($idleShutdownTimeout)
  {
    $this->idleShutdownTimeout = $idleShutdownTimeout;
  }
  
  public function getIdleShutdownTimeout()
  {
    return $this->idleShutdownTimeout;
  }
  
  public function setInstallGpuDriver($installGpuDriver)
  {
    $this->installGpuDriver = $installGpuDriver;
  }
  
  public function getInstallGpuDriver()
  {
    return $this->installGpuDriver;
  }
  
  public function setKernels($kernels)
  {
    $this->kernels = $kernels;
  }
  
  public function getKernels()
  {
    return $this->kernels;
  }
  
  public function setNotebookUpgradeSchedule($notebookUpgradeSchedule)
  {
    $this->notebookUpgradeSchedule = $notebookUpgradeSchedule;
  }
  
  public function getNotebookUpgradeSchedule()
  {
    return $this->notebookUpgradeSchedule;
  }
  
  public function setPostStartupScript($postStartupScript)
  {
    $this->postStartupScript = $postStartupScript;
  }
  
  public function getPostStartupScript()
  {
    return $this->postStartupScript;
  }
  
  public function setPostStartupScriptBehavior($postStartupScriptBehavior)
  {
    $this->postStartupScriptBehavior = $postStartupScriptBehavior;
  }
  
  public function getPostStartupScriptBehavior()
  {
    return $this->postStartupScriptBehavior;
  }
  
  public function setUpgradeable($upgradeable)
  {
    $this->upgradeable = $upgradeable;
  }
  
  public function getUpgradeable()
  {
    return $this->upgradeable;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(RuntimeSoftwareConfig::class, 'Google_Service_AIPlatformNotebooks_RuntimeSoftwareConfig');
