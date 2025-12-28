<?php


namespace Google\Service\SQLAdmin;

class SqlActiveDirectoryConfig extends \Google\Collection
{
  
  public const MODE_ACTIVE_DIRECTORY_MODE_UNSPECIFIED = 'ACTIVE_DIRECTORY_MODE_UNSPECIFIED';
  
  public const MODE_MANAGED_ACTIVE_DIRECTORY = 'MANAGED_ACTIVE_DIRECTORY';
  
  public const MODE_SELF_MANAGED_ACTIVE_DIRECTORY = 'SELF_MANAGED_ACTIVE_DIRECTORY';
  
  public const MODE_CUSTOMER_MANAGED_ACTIVE_DIRECTORY = 'CUSTOMER_MANAGED_ACTIVE_DIRECTORY';
  protected $collection_key = 'dnsServers';
  
  public $adminCredentialSecretName;
  
  public $dnsServers;
  
  public $domain;
  
  public $kind;
  
  public $mode;
  
  public $organizationalUnit;

  
  public function setAdminCredentialSecretName($adminCredentialSecretName)
  {
    $this->adminCredentialSecretName = $adminCredentialSecretName;
  }
  
  public function getAdminCredentialSecretName()
  {
    return $this->adminCredentialSecretName;
  }
  
  public function setDnsServers($dnsServers)
  {
    $this->dnsServers = $dnsServers;
  }
  
  public function getDnsServers()
  {
    return $this->dnsServers;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setOrganizationalUnit($organizationalUnit)
  {
    $this->organizationalUnit = $organizationalUnit;
  }
  
  public function getOrganizationalUnit()
  {
    return $this->organizationalUnit;
  }
}


class_alias(SqlActiveDirectoryConfig::class, 'Google_Service_SQLAdmin_SqlActiveDirectoryConfig');
