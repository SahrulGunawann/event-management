<?php


namespace Google\Service\AccessContextManager;

class GcpUserAccessBinding extends \Google\Collection
{
  protected $collection_key = 'scopedAccessSettings';
  
  public $accessLevels;
  
  public $dryRunAccessLevels;
  
  public $groupKey;
  
  public $name;
  protected $restrictedClientApplicationsType = Application::class;
  protected $restrictedClientApplicationsDataType = 'array';
  protected $scopedAccessSettingsType = ScopedAccessSettings::class;
  protected $scopedAccessSettingsDataType = 'array';
  protected $sessionSettingsType = SessionSettings::class;
  protected $sessionSettingsDataType = '';

  
  public function setAccessLevels($accessLevels)
  {
    $this->accessLevels = $accessLevels;
  }
  
  public function getAccessLevels()
  {
    return $this->accessLevels;
  }
  
  public function setDryRunAccessLevels($dryRunAccessLevels)
  {
    $this->dryRunAccessLevels = $dryRunAccessLevels;
  }
  
  public function getDryRunAccessLevels()
  {
    return $this->dryRunAccessLevels;
  }
  
  public function setGroupKey($groupKey)
  {
    $this->groupKey = $groupKey;
  }
  
  public function getGroupKey()
  {
    return $this->groupKey;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRestrictedClientApplications($restrictedClientApplications)
  {
    $this->restrictedClientApplications = $restrictedClientApplications;
  }
  
  public function getRestrictedClientApplications()
  {
    return $this->restrictedClientApplications;
  }
  
  public function setScopedAccessSettings($scopedAccessSettings)
  {
    $this->scopedAccessSettings = $scopedAccessSettings;
  }
  
  public function getScopedAccessSettings()
  {
    return $this->scopedAccessSettings;
  }
  
  public function setSessionSettings(SessionSettings $sessionSettings)
  {
    $this->sessionSettings = $sessionSettings;
  }
  
  public function getSessionSettings()
  {
    return $this->sessionSettings;
  }
}


class_alias(GcpUserAccessBinding::class, 'Google_Service_AccessContextManager_GcpUserAccessBinding');
