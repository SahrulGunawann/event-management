<?php


namespace Google\Service\Config;

class ConfigResource extends \Google\Model
{
  
  public const INTENT_INTENT_UNSPECIFIED = 'INTENT_UNSPECIFIED';
  
  public const INTENT_CREATE = 'CREATE';
  
  public const INTENT_UPDATE = 'UPDATE';
  
  public const INTENT_DELETE = 'DELETE';
  
  public const INTENT_RECREATE = 'RECREATE';
  
  public const INTENT_UNCHANGED = 'UNCHANGED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_PLANNED = 'PLANNED';
  
  public const STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATE_RECONCILED = 'RECONCILED';
  
  public const STATE_FAILED = 'FAILED';
  protected $caiAssetsType = ResourceCAIInfo::class;
  protected $caiAssetsDataType = 'map';
  
  public $intent;
  
  public $name;
  
  public $state;
  protected $terraformInfoType = ResourceTerraformInfo::class;
  protected $terraformInfoDataType = '';

  
  public function setCaiAssets($caiAssets)
  {
    $this->caiAssets = $caiAssets;
  }
  
  public function getCaiAssets()
  {
    return $this->caiAssets;
  }
  
  public function setIntent($intent)
  {
    $this->intent = $intent;
  }
  
  public function getIntent()
  {
    return $this->intent;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTerraformInfo(ResourceTerraformInfo $terraformInfo)
  {
    $this->terraformInfo = $terraformInfo;
  }
  
  public function getTerraformInfo()
  {
    return $this->terraformInfo;
  }
}


class_alias(ConfigResource::class, 'Google_Service_Config_ConfigResource');
