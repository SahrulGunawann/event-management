<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV1SecurityHealthAnalyticsCustomModule extends \Google\Model
{
  
  public const CLOUD_PROVIDER_CLOUD_PROVIDER_UNSPECIFIED = 'CLOUD_PROVIDER_UNSPECIFIED';
  
  public const CLOUD_PROVIDER_GOOGLE_CLOUD_PLATFORM = 'GOOGLE_CLOUD_PLATFORM';
  
  public const CLOUD_PROVIDER_AMAZON_WEB_SERVICES = 'AMAZON_WEB_SERVICES';
  
  public const CLOUD_PROVIDER_MICROSOFT_AZURE = 'MICROSOFT_AZURE';
  
  public const ENABLEMENT_STATE_ENABLEMENT_STATE_UNSPECIFIED = 'ENABLEMENT_STATE_UNSPECIFIED';
  
  public const ENABLEMENT_STATE_ENABLED = 'ENABLED';
  
  public const ENABLEMENT_STATE_DISABLED = 'DISABLED';
  
  public const ENABLEMENT_STATE_INHERITED = 'INHERITED';
  
  public $ancestorModule;
  
  public $cloudProvider;
  protected $customConfigType = GoogleCloudSecuritycenterV1CustomConfig::class;
  protected $customConfigDataType = '';
  
  public $displayName;
  
  public $enablementState;
  
  public $lastEditor;
  
  public $name;
  
  public $updateTime;

  
  public function setAncestorModule($ancestorModule)
  {
    $this->ancestorModule = $ancestorModule;
  }
  
  public function getAncestorModule()
  {
    return $this->ancestorModule;
  }
  
  public function setCloudProvider($cloudProvider)
  {
    $this->cloudProvider = $cloudProvider;
  }
  
  public function getCloudProvider()
  {
    return $this->cloudProvider;
  }
  
  public function setCustomConfig(GoogleCloudSecuritycenterV1CustomConfig $customConfig)
  {
    $this->customConfig = $customConfig;
  }
  
  public function getCustomConfig()
  {
    return $this->customConfig;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEnablementState($enablementState)
  {
    $this->enablementState = $enablementState;
  }
  
  public function getEnablementState()
  {
    return $this->enablementState;
  }
  
  public function setLastEditor($lastEditor)
  {
    $this->lastEditor = $lastEditor;
  }
  
  public function getLastEditor()
  {
    return $this->lastEditor;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudSecuritycenterV1SecurityHealthAnalyticsCustomModule::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV1SecurityHealthAnalyticsCustomModule');
