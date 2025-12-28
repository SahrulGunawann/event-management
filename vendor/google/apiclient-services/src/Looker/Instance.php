<?php


namespace Google\Service\Looker;

class Instance extends \Google\Model
{
  
  public const CLASS_TYPE_CLASS_TYPE_UNSPECIFIED = 'CLASS_TYPE_UNSPECIFIED';
  
  public const CLASS_TYPE_R1 = 'R1';
  
  public const CLASS_TYPE_P1 = 'P1';
  
  public const PLATFORM_EDITION_PLATFORM_EDITION_UNSPECIFIED = 'PLATFORM_EDITION_UNSPECIFIED';
  
  public const PLATFORM_EDITION_LOOKER_CORE_TRIAL = 'LOOKER_CORE_TRIAL';
  
  public const PLATFORM_EDITION_LOOKER_CORE_STANDARD = 'LOOKER_CORE_STANDARD';
  
  public const PLATFORM_EDITION_LOOKER_CORE_STANDARD_ANNUAL = 'LOOKER_CORE_STANDARD_ANNUAL';
  
  public const PLATFORM_EDITION_LOOKER_CORE_ENTERPRISE_ANNUAL = 'LOOKER_CORE_ENTERPRISE_ANNUAL';
  
  public const PLATFORM_EDITION_LOOKER_CORE_EMBED_ANNUAL = 'LOOKER_CORE_EMBED_ANNUAL';
  
  public const PLATFORM_EDITION_LOOKER_CORE_NONPROD_STANDARD_ANNUAL = 'LOOKER_CORE_NONPROD_STANDARD_ANNUAL';
  
  public const PLATFORM_EDITION_LOOKER_CORE_NONPROD_ENTERPRISE_ANNUAL = 'LOOKER_CORE_NONPROD_ENTERPRISE_ANNUAL';
  
  public const PLATFORM_EDITION_LOOKER_CORE_NONPROD_EMBED_ANNUAL = 'LOOKER_CORE_NONPROD_EMBED_ANNUAL';
  
  public const PLATFORM_EDITION_LOOKER_CORE_TRIAL_STANDARD = 'LOOKER_CORE_TRIAL_STANDARD';
  
  public const PLATFORM_EDITION_LOOKER_CORE_TRIAL_ENTERPRISE = 'LOOKER_CORE_TRIAL_ENTERPRISE';
  
  public const PLATFORM_EDITION_LOOKER_CORE_TRIAL_EMBED = 'LOOKER_CORE_TRIAL_EMBED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_EXPORTING = 'EXPORTING';
  
  public const STATE_IMPORTING = 'IMPORTING';
  protected $adminSettingsType = AdminSettings::class;
  protected $adminSettingsDataType = '';
  
  public $classType;
  
  public $consumerNetwork;
  protected $controlledEgressConfigType = ControlledEgressConfig::class;
  protected $controlledEgressConfigDataType = '';
  
  public $controlledEgressEnabled;
  
  public $createTime;
  protected $customDomainType = CustomDomain::class;
  protected $customDomainDataType = '';
  protected $denyMaintenancePeriodType = DenyMaintenancePeriod::class;
  protected $denyMaintenancePeriodDataType = '';
  
  public $egressPublicIp;
  protected $encryptionConfigType = EncryptionConfig::class;
  protected $encryptionConfigDataType = '';
  
  public $fipsEnabled;
  
  public $geminiEnabled;
  
  public $ingressPrivateIp;
  
  public $ingressPublicIp;
  protected $lastDenyMaintenancePeriodType = DenyMaintenancePeriod::class;
  protected $lastDenyMaintenancePeriodDataType = '';
  
  public $linkedLspProjectNumber;
  
  public $lookerUri;
  
  public $lookerVersion;
  protected $maintenanceScheduleType = MaintenanceSchedule::class;
  protected $maintenanceScheduleDataType = '';
  protected $maintenanceWindowType = MaintenanceWindow::class;
  protected $maintenanceWindowDataType = '';
  
  public $name;
  protected $oauthConfigType = OAuthConfig::class;
  protected $oauthConfigDataType = '';
  protected $periodicExportConfigType = PeriodicExportConfig::class;
  protected $periodicExportConfigDataType = '';
  
  public $platformEdition;
  
  public $privateIpEnabled;
  protected $pscConfigType = PscConfig::class;
  protected $pscConfigDataType = '';
  
  public $pscEnabled;
  
  public $publicIpEnabled;
  
  public $reservedRange;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  
  public $updateTime;
  protected $userMetadataType = UserMetadata::class;
  protected $userMetadataDataType = '';

  
  public function setAdminSettings(AdminSettings $adminSettings)
  {
    $this->adminSettings = $adminSettings;
  }
  
  public function getAdminSettings()
  {
    return $this->adminSettings;
  }
  
  public function setClassType($classType)
  {
    $this->classType = $classType;
  }
  
  public function getClassType()
  {
    return $this->classType;
  }
  
  public function setConsumerNetwork($consumerNetwork)
  {
    $this->consumerNetwork = $consumerNetwork;
  }
  
  public function getConsumerNetwork()
  {
    return $this->consumerNetwork;
  }
  
  public function setControlledEgressConfig(ControlledEgressConfig $controlledEgressConfig)
  {
    $this->controlledEgressConfig = $controlledEgressConfig;
  }
  
  public function getControlledEgressConfig()
  {
    return $this->controlledEgressConfig;
  }
  
  public function setControlledEgressEnabled($controlledEgressEnabled)
  {
    $this->controlledEgressEnabled = $controlledEgressEnabled;
  }
  
  public function getControlledEgressEnabled()
  {
    return $this->controlledEgressEnabled;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomDomain(CustomDomain $customDomain)
  {
    $this->customDomain = $customDomain;
  }
  
  public function getCustomDomain()
  {
    return $this->customDomain;
  }
  
  public function setDenyMaintenancePeriod(DenyMaintenancePeriod $denyMaintenancePeriod)
  {
    $this->denyMaintenancePeriod = $denyMaintenancePeriod;
  }
  
  public function getDenyMaintenancePeriod()
  {
    return $this->denyMaintenancePeriod;
  }
  
  public function setEgressPublicIp($egressPublicIp)
  {
    $this->egressPublicIp = $egressPublicIp;
  }
  
  public function getEgressPublicIp()
  {
    return $this->egressPublicIp;
  }
  
  public function setEncryptionConfig(EncryptionConfig $encryptionConfig)
  {
    $this->encryptionConfig = $encryptionConfig;
  }
  
  public function getEncryptionConfig()
  {
    return $this->encryptionConfig;
  }
  
  public function setFipsEnabled($fipsEnabled)
  {
    $this->fipsEnabled = $fipsEnabled;
  }
  
  public function getFipsEnabled()
  {
    return $this->fipsEnabled;
  }
  
  public function setGeminiEnabled($geminiEnabled)
  {
    $this->geminiEnabled = $geminiEnabled;
  }
  
  public function getGeminiEnabled()
  {
    return $this->geminiEnabled;
  }
  
  public function setIngressPrivateIp($ingressPrivateIp)
  {
    $this->ingressPrivateIp = $ingressPrivateIp;
  }
  
  public function getIngressPrivateIp()
  {
    return $this->ingressPrivateIp;
  }
  
  public function setIngressPublicIp($ingressPublicIp)
  {
    $this->ingressPublicIp = $ingressPublicIp;
  }
  
  public function getIngressPublicIp()
  {
    return $this->ingressPublicIp;
  }
  
  public function setLastDenyMaintenancePeriod(DenyMaintenancePeriod $lastDenyMaintenancePeriod)
  {
    $this->lastDenyMaintenancePeriod = $lastDenyMaintenancePeriod;
  }
  
  public function getLastDenyMaintenancePeriod()
  {
    return $this->lastDenyMaintenancePeriod;
  }
  
  public function setLinkedLspProjectNumber($linkedLspProjectNumber)
  {
    $this->linkedLspProjectNumber = $linkedLspProjectNumber;
  }
  
  public function getLinkedLspProjectNumber()
  {
    return $this->linkedLspProjectNumber;
  }
  
  public function setLookerUri($lookerUri)
  {
    $this->lookerUri = $lookerUri;
  }
  
  public function getLookerUri()
  {
    return $this->lookerUri;
  }
  
  public function setLookerVersion($lookerVersion)
  {
    $this->lookerVersion = $lookerVersion;
  }
  
  public function getLookerVersion()
  {
    return $this->lookerVersion;
  }
  
  public function setMaintenanceSchedule(MaintenanceSchedule $maintenanceSchedule)
  {
    $this->maintenanceSchedule = $maintenanceSchedule;
  }
  
  public function getMaintenanceSchedule()
  {
    return $this->maintenanceSchedule;
  }
  
  public function setMaintenanceWindow(MaintenanceWindow $maintenanceWindow)
  {
    $this->maintenanceWindow = $maintenanceWindow;
  }
  
  public function getMaintenanceWindow()
  {
    return $this->maintenanceWindow;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOauthConfig(OAuthConfig $oauthConfig)
  {
    $this->oauthConfig = $oauthConfig;
  }
  
  public function getOauthConfig()
  {
    return $this->oauthConfig;
  }
  
  public function setPeriodicExportConfig(PeriodicExportConfig $periodicExportConfig)
  {
    $this->periodicExportConfig = $periodicExportConfig;
  }
  
  public function getPeriodicExportConfig()
  {
    return $this->periodicExportConfig;
  }
  
  public function setPlatformEdition($platformEdition)
  {
    $this->platformEdition = $platformEdition;
  }
  
  public function getPlatformEdition()
  {
    return $this->platformEdition;
  }
  
  public function setPrivateIpEnabled($privateIpEnabled)
  {
    $this->privateIpEnabled = $privateIpEnabled;
  }
  
  public function getPrivateIpEnabled()
  {
    return $this->privateIpEnabled;
  }
  
  public function setPscConfig(PscConfig $pscConfig)
  {
    $this->pscConfig = $pscConfig;
  }
  
  public function getPscConfig()
  {
    return $this->pscConfig;
  }
  
  public function setPscEnabled($pscEnabled)
  {
    $this->pscEnabled = $pscEnabled;
  }
  
  public function getPscEnabled()
  {
    return $this->pscEnabled;
  }
  
  public function setPublicIpEnabled($publicIpEnabled)
  {
    $this->publicIpEnabled = $publicIpEnabled;
  }
  
  public function getPublicIpEnabled()
  {
    return $this->publicIpEnabled;
  }
  
  public function setReservedRange($reservedRange)
  {
    $this->reservedRange = $reservedRange;
  }
  
  public function getReservedRange()
  {
    return $this->reservedRange;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserMetadata(UserMetadata $userMetadata)
  {
    $this->userMetadata = $userMetadata;
  }
  
  public function getUserMetadata()
  {
    return $this->userMetadata;
  }
}


class_alias(Instance::class, 'Google_Service_Looker_Instance');
