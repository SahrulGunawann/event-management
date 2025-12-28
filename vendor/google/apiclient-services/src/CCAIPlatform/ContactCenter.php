<?php


namespace Google\Service\CCAIPlatform;

class ContactCenter extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_STATE_DEPLOYING = 'STATE_DEPLOYING';
  
  public const STATE_STATE_DEPLOYED = 'STATE_DEPLOYED';
  
  public const STATE_STATE_TERMINATING = 'STATE_TERMINATING';
  
  public const STATE_STATE_FAILED = 'STATE_FAILED';
  
  public const STATE_STATE_TERMINATING_FAILED = 'STATE_TERMINATING_FAILED';
  
  public const STATE_STATE_TERMINATED = 'STATE_TERMINATED';
  
  public const STATE_STATE_IN_GRACE_PERIOD = 'STATE_IN_GRACE_PERIOD';
  
  public const STATE_STATE_FAILING_OVER = 'STATE_FAILING_OVER';
  
  public const STATE_STATE_DEGRADED = 'STATE_DEGRADED';
  
  public const STATE_STATE_REPAIRING = 'STATE_REPAIRING';
  protected $collection_key = 'privateComponents';
  protected $adminUserType = AdminUser::class;
  protected $adminUserDataType = '';
  
  public $advancedReportingEnabled;
  
  public $ccaipManagedUsers;
  
  public $createTime;
  protected $criticalType = Critical::class;
  protected $criticalDataType = '';
  
  public $customerDomainPrefix;
  
  public $displayName;
  protected $earlyType = Early::class;
  protected $earlyDataType = '';
  protected $featureConfigType = FeatureConfig::class;
  protected $featureConfigDataType = '';
  protected $instanceConfigType = InstanceConfig::class;
  protected $instanceConfigDataType = '';
  
  public $kmsKey;
  
  public $labels;
  
  public $name;
  protected $normalType = Normal::class;
  protected $normalDataType = '';
  protected $privateAccessType = PrivateAccess::class;
  protected $privateAccessDataType = '';
  
  public $privateComponents;
  
  public $releaseVersion;
  protected $samlParamsType = SAMLParams::class;
  protected $samlParamsDataType = '';
  
  public $state;
  
  public $updateTime;
  protected $urisType = URIs::class;
  protected $urisDataType = '';
  
  public $userEmail;

  
  public function setAdminUser(AdminUser $adminUser)
  {
    $this->adminUser = $adminUser;
  }
  
  public function getAdminUser()
  {
    return $this->adminUser;
  }
  
  public function setAdvancedReportingEnabled($advancedReportingEnabled)
  {
    $this->advancedReportingEnabled = $advancedReportingEnabled;
  }
  
  public function getAdvancedReportingEnabled()
  {
    return $this->advancedReportingEnabled;
  }
  
  public function setCcaipManagedUsers($ccaipManagedUsers)
  {
    $this->ccaipManagedUsers = $ccaipManagedUsers;
  }
  
  public function getCcaipManagedUsers()
  {
    return $this->ccaipManagedUsers;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCritical(Critical $critical)
  {
    $this->critical = $critical;
  }
  
  public function getCritical()
  {
    return $this->critical;
  }
  
  public function setCustomerDomainPrefix($customerDomainPrefix)
  {
    $this->customerDomainPrefix = $customerDomainPrefix;
  }
  
  public function getCustomerDomainPrefix()
  {
    return $this->customerDomainPrefix;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEarly(Early $early)
  {
    $this->early = $early;
  }
  
  public function getEarly()
  {
    return $this->early;
  }
  
  public function setFeatureConfig(FeatureConfig $featureConfig)
  {
    $this->featureConfig = $featureConfig;
  }
  
  public function getFeatureConfig()
  {
    return $this->featureConfig;
  }
  
  public function setInstanceConfig(InstanceConfig $instanceConfig)
  {
    $this->instanceConfig = $instanceConfig;
  }
  
  public function getInstanceConfig()
  {
    return $this->instanceConfig;
  }
  
  public function setKmsKey($kmsKey)
  {
    $this->kmsKey = $kmsKey;
  }
  
  public function getKmsKey()
  {
    return $this->kmsKey;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNormal(Normal $normal)
  {
    $this->normal = $normal;
  }
  
  public function getNormal()
  {
    return $this->normal;
  }
  
  public function setPrivateAccess(PrivateAccess $privateAccess)
  {
    $this->privateAccess = $privateAccess;
  }
  
  public function getPrivateAccess()
  {
    return $this->privateAccess;
  }
  
  public function setPrivateComponents($privateComponents)
  {
    $this->privateComponents = $privateComponents;
  }
  
  public function getPrivateComponents()
  {
    return $this->privateComponents;
  }
  
  public function setReleaseVersion($releaseVersion)
  {
    $this->releaseVersion = $releaseVersion;
  }
  
  public function getReleaseVersion()
  {
    return $this->releaseVersion;
  }
  
  public function setSamlParams(SAMLParams $samlParams)
  {
    $this->samlParams = $samlParams;
  }
  
  public function getSamlParams()
  {
    return $this->samlParams;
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
  
  public function setUris(URIs $uris)
  {
    $this->uris = $uris;
  }
  
  public function getUris()
  {
    return $this->uris;
  }
  
  public function setUserEmail($userEmail)
  {
    $this->userEmail = $userEmail;
  }
  
  public function getUserEmail()
  {
    return $this->userEmail;
  }
}


class_alias(ContactCenter::class, 'Google_Service_CCAIPlatform_ContactCenter');
