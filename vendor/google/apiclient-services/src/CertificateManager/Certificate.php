<?php


namespace Google\Service\CertificateManager;

class Certificate extends \Google\Collection
{
  
  public const SCOPE_DEFAULT = 'DEFAULT';
  
  public const SCOPE_EDGE_CACHE = 'EDGE_CACHE';
  
  public const SCOPE_ALL_REGIONS = 'ALL_REGIONS';
  
  public const SCOPE_CLIENT_AUTH = 'CLIENT_AUTH';
  protected $collection_key = 'usedBy';
  
  public $createTime;
  
  public $description;
  
  public $expireTime;
  
  public $labels;
  protected $managedType = ManagedCertificate::class;
  protected $managedDataType = '';
  protected $managedIdentityType = ManagedIdentityCertificate::class;
  protected $managedIdentityDataType = '';
  
  public $name;
  
  public $pemCertificate;
  
  public $sanDnsnames;
  
  public $scope;
  protected $selfManagedType = SelfManagedCertificate::class;
  protected $selfManagedDataType = '';
  
  public $updateTime;
  protected $usedByType = UsedBy::class;
  protected $usedByDataType = 'array';

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setManaged(ManagedCertificate $managed)
  {
    $this->managed = $managed;
  }
  
  public function getManaged()
  {
    return $this->managed;
  }
  
  public function setManagedIdentity(ManagedIdentityCertificate $managedIdentity)
  {
    $this->managedIdentity = $managedIdentity;
  }
  
  public function getManagedIdentity()
  {
    return $this->managedIdentity;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPemCertificate($pemCertificate)
  {
    $this->pemCertificate = $pemCertificate;
  }
  
  public function getPemCertificate()
  {
    return $this->pemCertificate;
  }
  
  public function setSanDnsnames($sanDnsnames)
  {
    $this->sanDnsnames = $sanDnsnames;
  }
  
  public function getSanDnsnames()
  {
    return $this->sanDnsnames;
  }
  
  public function setScope($scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
  
  public function setSelfManaged(SelfManagedCertificate $selfManaged)
  {
    $this->selfManaged = $selfManaged;
  }
  
  public function getSelfManaged()
  {
    return $this->selfManaged;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUsedBy($usedBy)
  {
    $this->usedBy = $usedBy;
  }
  
  public function getUsedBy()
  {
    return $this->usedBy;
  }
}


class_alias(Certificate::class, 'Google_Service_CertificateManager_Certificate');
