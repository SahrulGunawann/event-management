<?php


namespace Google\Service\NetAppFiles;

class ActiveDirectory extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_IN_USE = 'IN_USE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_ERROR = 'ERROR';
  
  public const STATE_DIAGNOSING = 'DIAGNOSING';
  protected $collection_key = 'securityOperators';
  
  public $administrators;
  
  public $aesEncryption;
  
  public $backupOperators;
  
  public $createTime;
  
  public $description;
  
  public $dns;
  
  public $domain;
  
  public $encryptDcConnections;
  
  public $kdcHostname;
  
  public $kdcIp;
  
  public $labels;
  
  public $ldapSigning;
  
  public $name;
  
  public $netBiosPrefix;
  
  public $nfsUsersWithLdap;
  
  public $organizationalUnit;
  
  public $password;
  
  public $securityOperators;
  
  public $site;
  
  public $state;
  
  public $stateDetails;
  
  public $username;

  
  public function setAdministrators($administrators)
  {
    $this->administrators = $administrators;
  }
  
  public function getAdministrators()
  {
    return $this->administrators;
  }
  
  public function setAesEncryption($aesEncryption)
  {
    $this->aesEncryption = $aesEncryption;
  }
  
  public function getAesEncryption()
  {
    return $this->aesEncryption;
  }
  
  public function setBackupOperators($backupOperators)
  {
    $this->backupOperators = $backupOperators;
  }
  
  public function getBackupOperators()
  {
    return $this->backupOperators;
  }
  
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
  
  public function setDns($dns)
  {
    $this->dns = $dns;
  }
  
  public function getDns()
  {
    return $this->dns;
  }
  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setEncryptDcConnections($encryptDcConnections)
  {
    $this->encryptDcConnections = $encryptDcConnections;
  }
  
  public function getEncryptDcConnections()
  {
    return $this->encryptDcConnections;
  }
  
  public function setKdcHostname($kdcHostname)
  {
    $this->kdcHostname = $kdcHostname;
  }
  
  public function getKdcHostname()
  {
    return $this->kdcHostname;
  }
  
  public function setKdcIp($kdcIp)
  {
    $this->kdcIp = $kdcIp;
  }
  
  public function getKdcIp()
  {
    return $this->kdcIp;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLdapSigning($ldapSigning)
  {
    $this->ldapSigning = $ldapSigning;
  }
  
  public function getLdapSigning()
  {
    return $this->ldapSigning;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetBiosPrefix($netBiosPrefix)
  {
    $this->netBiosPrefix = $netBiosPrefix;
  }
  
  public function getNetBiosPrefix()
  {
    return $this->netBiosPrefix;
  }
  
  public function setNfsUsersWithLdap($nfsUsersWithLdap)
  {
    $this->nfsUsersWithLdap = $nfsUsersWithLdap;
  }
  
  public function getNfsUsersWithLdap()
  {
    return $this->nfsUsersWithLdap;
  }
  
  public function setOrganizationalUnit($organizationalUnit)
  {
    $this->organizationalUnit = $organizationalUnit;
  }
  
  public function getOrganizationalUnit()
  {
    return $this->organizationalUnit;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setSecurityOperators($securityOperators)
  {
    $this->securityOperators = $securityOperators;
  }
  
  public function getSecurityOperators()
  {
    return $this->securityOperators;
  }
  
  public function setSite($site)
  {
    $this->site = $site;
  }
  
  public function getSite()
  {
    return $this->site;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateDetails($stateDetails)
  {
    $this->stateDetails = $stateDetails;
  }
  
  public function getStateDetails()
  {
    return $this->stateDetails;
  }
  
  public function setUsername($username)
  {
    $this->username = $username;
  }
  
  public function getUsername()
  {
    return $this->username;
  }
}


class_alias(ActiveDirectory::class, 'Google_Service_NetAppFiles_ActiveDirectory');
