<?php


namespace Google\Service\NetworkSecurity;

class TlsInspectionPolicy extends \Google\Collection
{
  
  public const MIN_TLS_VERSION_TLS_VERSION_UNSPECIFIED = 'TLS_VERSION_UNSPECIFIED';
  
  public const MIN_TLS_VERSION_TLS_1_0 = 'TLS_1_0';
  
  public const MIN_TLS_VERSION_TLS_1_1 = 'TLS_1_1';
  
  public const MIN_TLS_VERSION_TLS_1_2 = 'TLS_1_2';
  
  public const MIN_TLS_VERSION_TLS_1_3 = 'TLS_1_3';
  
  public const TLS_FEATURE_PROFILE_PROFILE_UNSPECIFIED = 'PROFILE_UNSPECIFIED';
  
  public const TLS_FEATURE_PROFILE_PROFILE_COMPATIBLE = 'PROFILE_COMPATIBLE';
  
  public const TLS_FEATURE_PROFILE_PROFILE_MODERN = 'PROFILE_MODERN';
  
  public const TLS_FEATURE_PROFILE_PROFILE_RESTRICTED = 'PROFILE_RESTRICTED';
  
  public const TLS_FEATURE_PROFILE_PROFILE_CUSTOM = 'PROFILE_CUSTOM';
  protected $collection_key = 'customTlsFeatures';
  
  public $caPool;
  
  public $createTime;
  
  public $customTlsFeatures;
  
  public $description;
  
  public $excludePublicCaSet;
  
  public $minTlsVersion;
  
  public $name;
  
  public $tlsFeatureProfile;
  
  public $trustConfig;
  
  public $updateTime;

  
  public function setCaPool($caPool)
  {
    $this->caPool = $caPool;
  }
  
  public function getCaPool()
  {
    return $this->caPool;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomTlsFeatures($customTlsFeatures)
  {
    $this->customTlsFeatures = $customTlsFeatures;
  }
  
  public function getCustomTlsFeatures()
  {
    return $this->customTlsFeatures;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExcludePublicCaSet($excludePublicCaSet)
  {
    $this->excludePublicCaSet = $excludePublicCaSet;
  }
  
  public function getExcludePublicCaSet()
  {
    return $this->excludePublicCaSet;
  }
  
  public function setMinTlsVersion($minTlsVersion)
  {
    $this->minTlsVersion = $minTlsVersion;
  }
  
  public function getMinTlsVersion()
  {
    return $this->minTlsVersion;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setTlsFeatureProfile($tlsFeatureProfile)
  {
    $this->tlsFeatureProfile = $tlsFeatureProfile;
  }
  
  public function getTlsFeatureProfile()
  {
    return $this->tlsFeatureProfile;
  }
  
  public function setTrustConfig($trustConfig)
  {
    $this->trustConfig = $trustConfig;
  }
  
  public function getTrustConfig()
  {
    return $this->trustConfig;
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


class_alias(TlsInspectionPolicy::class, 'Google_Service_NetworkSecurity_TlsInspectionPolicy');
