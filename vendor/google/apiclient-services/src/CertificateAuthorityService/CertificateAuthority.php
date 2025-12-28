<?php


namespace Google\Service\CertificateAuthorityService;

class CertificateAuthority extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public const STATE_STAGED = 'STAGED';
  
  public const STATE_AWAITING_USER_ACTIVATION = 'AWAITING_USER_ACTIVATION';
  
  public const STATE_DELETED = 'DELETED';
  
  public const TIER_TIER_UNSPECIFIED = 'TIER_UNSPECIFIED';
  
  public const TIER_ENTERPRISE = 'ENTERPRISE';
  
  public const TIER_DEVOPS = 'DEVOPS';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_SELF_SIGNED = 'SELF_SIGNED';
  
  public const TYPE_SUBORDINATE = 'SUBORDINATE';
  protected $collection_key = 'pemCaCertificates';
  protected $accessUrlsType = AccessUrls::class;
  protected $accessUrlsDataType = '';
  protected $caCertificateDescriptionsType = CertificateDescription::class;
  protected $caCertificateDescriptionsDataType = 'array';
  protected $configType = CertificateConfig::class;
  protected $configDataType = '';
  
  public $createTime;
  
  public $deleteTime;
  
  public $expireTime;
  
  public $gcsBucket;
  protected $keySpecType = KeyVersionSpec::class;
  protected $keySpecDataType = '';
  
  public $labels;
  
  public $lifetime;
  
  public $name;
  
  public $pemCaCertificates;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  
  public $state;
  protected $subordinateConfigType = SubordinateConfig::class;
  protected $subordinateConfigDataType = '';
  
  public $tier;
  
  public $type;
  
  public $updateTime;
  protected $userDefinedAccessUrlsType = UserDefinedAccessUrls::class;
  protected $userDefinedAccessUrlsDataType = '';

  
  public function setAccessUrls(AccessUrls $accessUrls)
  {
    $this->accessUrls = $accessUrls;
  }
  
  public function getAccessUrls()
  {
    return $this->accessUrls;
  }
  
  public function setCaCertificateDescriptions($caCertificateDescriptions)
  {
    $this->caCertificateDescriptions = $caCertificateDescriptions;
  }
  
  public function getCaCertificateDescriptions()
  {
    return $this->caCertificateDescriptions;
  }
  
  public function setConfig(CertificateConfig $config)
  {
    $this->config = $config;
  }
  
  public function getConfig()
  {
    return $this->config;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeleteTime($deleteTime)
  {
    $this->deleteTime = $deleteTime;
  }
  
  public function getDeleteTime()
  {
    return $this->deleteTime;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setGcsBucket($gcsBucket)
  {
    $this->gcsBucket = $gcsBucket;
  }
  
  public function getGcsBucket()
  {
    return $this->gcsBucket;
  }
  
  public function setKeySpec(KeyVersionSpec $keySpec)
  {
    $this->keySpec = $keySpec;
  }
  
  public function getKeySpec()
  {
    return $this->keySpec;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLifetime($lifetime)
  {
    $this->lifetime = $lifetime;
  }
  
  public function getLifetime()
  {
    return $this->lifetime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPemCaCertificates($pemCaCertificates)
  {
    $this->pemCaCertificates = $pemCaCertificates;
  }
  
  public function getPemCaCertificates()
  {
    return $this->pemCaCertificates;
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
  
  public function setSubordinateConfig(SubordinateConfig $subordinateConfig)
  {
    $this->subordinateConfig = $subordinateConfig;
  }
  
  public function getSubordinateConfig()
  {
    return $this->subordinateConfig;
  }
  
  public function setTier($tier)
  {
    $this->tier = $tier;
  }
  
  public function getTier()
  {
    return $this->tier;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserDefinedAccessUrls(UserDefinedAccessUrls $userDefinedAccessUrls)
  {
    $this->userDefinedAccessUrls = $userDefinedAccessUrls;
  }
  
  public function getUserDefinedAccessUrls()
  {
    return $this->userDefinedAccessUrls;
  }
}


class_alias(CertificateAuthority::class, 'Google_Service_CertificateAuthorityService_CertificateAuthority');
