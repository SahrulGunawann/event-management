<?php


namespace Google\Service\Compute;

class SslPolicy extends \Google\Collection
{
  
  public const MIN_TLS_VERSION_TLS_1_0 = 'TLS_1_0';
  
  public const MIN_TLS_VERSION_TLS_1_1 = 'TLS_1_1';
  
  public const MIN_TLS_VERSION_TLS_1_2 = 'TLS_1_2';
  
  public const MIN_TLS_VERSION_TLS_1_3 = 'TLS_1_3';
  
  public const PROFILE_COMPATIBLE = 'COMPATIBLE';
  
  public const PROFILE_CUSTOM = 'CUSTOM';
  
  public const PROFILE_FIPS_202205 = 'FIPS_202205';
  
  public const PROFILE_MODERN = 'MODERN';
  
  public const PROFILE_RESTRICTED = 'RESTRICTED';
  protected $collection_key = 'warnings';
  
  public $creationTimestamp;
  
  public $customFeatures;
  
  public $description;
  
  public $enabledFeatures;
  
  public $fingerprint;
  
  public $id;
  
  public $kind;
  
  public $minTlsVersion;
  
  public $name;
  
  public $profile;
  
  public $region;
  
  public $selfLink;
  protected $warningsType = SslPolicyWarnings::class;
  protected $warningsDataType = 'array';

  
  public function setCreationTimestamp($creationTimestamp)
  {
    $this->creationTimestamp = $creationTimestamp;
  }
  
  public function getCreationTimestamp()
  {
    return $this->creationTimestamp;
  }
  
  public function setCustomFeatures($customFeatures)
  {
    $this->customFeatures = $customFeatures;
  }
  
  public function getCustomFeatures()
  {
    return $this->customFeatures;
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
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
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
  
  public function setProfile($profile)
  {
    $this->profile = $profile;
  }
  
  public function getProfile()
  {
    return $this->profile;
  }
  
  public function setRegion($region)
  {
    $this->region = $region;
  }
  
  public function getRegion()
  {
    return $this->region;
  }
  
  public function setSelfLink($selfLink)
  {
    $this->selfLink = $selfLink;
  }
  
  public function getSelfLink()
  {
    return $this->selfLink;
  }
  
  public function setWarnings($warnings)
  {
    $this->warnings = $warnings;
  }
  
  public function getWarnings()
  {
    return $this->warnings;
  }
}


class_alias(SslPolicy::class, 'Google_Service_Compute_SslPolicy');
