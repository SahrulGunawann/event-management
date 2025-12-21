<?php


namespace Google\Service\AndroidEnterprise;

class AutoInstallPolicy extends \Google\Collection
{
  public const AUTO_INSTALL_MODE_autoInstallModeUnspecified = 'autoInstallModeUnspecified';
  
  public const AUTO_INSTALL_MODE_doNotAutoInstall = 'doNotAutoInstall';
  
  public const AUTO_INSTALL_MODE_autoInstallOnce = 'autoInstallOnce';
  
  public const AUTO_INSTALL_MODE_forceAutoInstall = 'forceAutoInstall';
  protected $collection_key = 'autoInstallConstraint';
  protected $autoInstallConstraintType = AutoInstallConstraint::class;
  protected $autoInstallConstraintDataType = 'array';
  
  public $autoInstallMode;
  
  public $autoInstallPriority;
  
  public $minimumVersionCode;

  
  public function setAutoInstallConstraint($autoInstallConstraint)
  {
    $this->autoInstallConstraint = $autoInstallConstraint;
  }
  
  public function getAutoInstallConstraint()
  {
    return $this->autoInstallConstraint;
  }
  
  public function setAutoInstallMode($autoInstallMode)
  {
    $this->autoInstallMode = $autoInstallMode;
  }
  
  public function getAutoInstallMode()
  {
    return $this->autoInstallMode;
  }
  
  public function setAutoInstallPriority($autoInstallPriority)
  {
    $this->autoInstallPriority = $autoInstallPriority;
  }
  
  public function getAutoInstallPriority()
  {
    return $this->autoInstallPriority;
  }
  
  public function setMinimumVersionCode($minimumVersionCode)
  {
    $this->minimumVersionCode = $minimumVersionCode;
  }
  
  public function getMinimumVersionCode()
  {
    return $this->minimumVersionCode;
  }
}


class_alias(AutoInstallPolicy::class, 'Google_Service_AndroidEnterprise_AutoInstallPolicy');
