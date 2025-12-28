<?php


namespace Google\Service\AccessContextManager;

class ScopedAccessSettings extends \Google\Model
{
  protected $activeSettingsType = AccessSettings::class;
  protected $activeSettingsDataType = '';
  protected $dryRunSettingsType = AccessSettings::class;
  protected $dryRunSettingsDataType = '';
  protected $scopeType = AccessScope::class;
  protected $scopeDataType = '';

  
  public function setActiveSettings(AccessSettings $activeSettings)
  {
    $this->activeSettings = $activeSettings;
  }
  
  public function getActiveSettings()
  {
    return $this->activeSettings;
  }
  
  public function setDryRunSettings(AccessSettings $dryRunSettings)
  {
    $this->dryRunSettings = $dryRunSettings;
  }
  
  public function getDryRunSettings()
  {
    return $this->dryRunSettings;
  }
  
  public function setScope(AccessScope $scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(ScopedAccessSettings::class, 'Google_Service_AccessContextManager_ScopedAccessSettings');
