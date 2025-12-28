<?php


namespace Google\Service\Container;

class GkeAutoUpgradeConfig extends \Google\Model
{
  
  public const PATCH_MODE_PATCH_MODE_UNSPECIFIED = 'PATCH_MODE_UNSPECIFIED';
  
  public const PATCH_MODE_ACCELERATED = 'ACCELERATED';
  
  public $patchMode;

  
  public function setPatchMode($patchMode)
  {
    $this->patchMode = $patchMode;
  }
  
  public function getPatchMode()
  {
    return $this->patchMode;
  }
}


class_alias(GkeAutoUpgradeConfig::class, 'Google_Service_Container_GkeAutoUpgradeConfig');
