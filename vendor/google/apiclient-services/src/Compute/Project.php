<?php


namespace Google\Service\Compute;

class Project extends \Google\Collection
{
  
  public const CLOUD_ARMOR_TIER_CA_ENTERPRISE_ANNUAL = 'CA_ENTERPRISE_ANNUAL';
  
  public const CLOUD_ARMOR_TIER_CA_ENTERPRISE_PAYGO = 'CA_ENTERPRISE_PAYGO';
  
  public const CLOUD_ARMOR_TIER_CA_STANDARD = 'CA_STANDARD';
  
  public const DEFAULT_NETWORK_TIER_FIXED_STANDARD = 'FIXED_STANDARD';
  
  public const DEFAULT_NETWORK_TIER_PREMIUM = 'PREMIUM';
  
  public const DEFAULT_NETWORK_TIER_STANDARD = 'STANDARD';
  
  public const DEFAULT_NETWORK_TIER_STANDARD_OVERRIDES_FIXED_STANDARD = 'STANDARD_OVERRIDES_FIXED_STANDARD';
  public const VM_DNS_SETTING_GLOBAL_DEFAULT = 'GLOBAL_DEFAULT';
  public const VM_DNS_SETTING_UNSPECIFIED_VM_DNS_SETTING = 'UNSPECIFIED_VM_DNS_SETTING';
  public const VM_DNS_SETTING_ZONAL_DEFAULT = 'ZONAL_DEFAULT';
  public const VM_DNS_SETTING_ZONAL_ONLY = 'ZONAL_ONLY';
  public const XPN_PROJECT_STATUS_HOST = 'HOST';
  public const XPN_PROJECT_STATUS_UNSPECIFIED_XPN_PROJECT_STATUS = 'UNSPECIFIED_XPN_PROJECT_STATUS';
  protected $collection_key = 'quotas';
  
  public $cloudArmorTier;
  protected $commonInstanceMetadataType = Metadata::class;
  protected $commonInstanceMetadataDataType = '';
  
  public $creationTimestamp;
  
  public $defaultNetworkTier;
  
  public $defaultServiceAccount;
  
  public $description;
  
  public $enabledFeatures;
  
  public $id;
  
  public $kind;
  
  public $name;
  protected $quotasType = Quota::class;
  protected $quotasDataType = 'array';
  
  public $selfLink;
  protected $usageExportLocationType = UsageExportLocation::class;
  protected $usageExportLocationDataType = '';
  
  public $vmDnsSetting;
  
  public $xpnProjectStatus;

  
  public function setCloudArmorTier($cloudArmorTier)
  {
    $this->cloudArmorTier = $cloudArmorTier;
  }
  
  public function getCloudArmorTier()
  {
    return $this->cloudArmorTier;
  }
  
  public function setCommonInstanceMetadata(Metadata $commonInstanceMetadata)
  {
    $this->commonInstanceMetadata = $commonInstanceMetadata;
  }
  
  public function getCommonInstanceMetadata()
  {
    return $this->commonInstanceMetadata;
  }
  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setDefaultNetworkTier($defaultNetworkTier)
  {
    $this->defaultNetworkTier = $defaultNetworkTier;
  }
  
  public function getDefaultNetworkTier()
  {
    return $this->defaultNetworkTier;
  }
  
  public function setDefaultServiceAccount($defaultServiceAccount)
  {
    $this->defaultServiceAccount = $defaultServiceAccount;
  }
  
  public function getDefaultServiceAccount()
  {
    return $this->defaultServiceAccount;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEnabledFeatures($enabledFeatures)
  {
    $this->enabledFeatures = $enabledFeatures;
  }
  
  public function getEnabledFeatures()
  {
    return $this->enabledFeatures;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQuotas($quotas)
  {
    $this->quotas = $quotas;
  }
  
  public function getQuotas()
  {
    return $this->quotas;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setUsageExportLocation(UsageExportLocation $usageExportLocation)
  {
    $this->usageExportLocation = $usageExportLocation;
  }
  
  public function getUsageExportLocation()
  {
    return $this->usageExportLocation;
  }
  
  public function setVmDnsSetting($vmDnsSetting)
  {
    $this->vmDnsSetting = $vmDnsSetting;
  }
  
  public function getVmDnsSetting()
  {
    return $this->vmDnsSetting;
  }
  
  public function setXpnProjectStatus($xpnProjectStatus)
  {
    $this->xpnProjectStatus = $xpnProjectStatus;
  }
  
  public function getXpnProjectStatus()
  {
    return $this->xpnProjectStatus;
  }
}


class_alias(Project::class, 'Google_Service_Compute_Project');
