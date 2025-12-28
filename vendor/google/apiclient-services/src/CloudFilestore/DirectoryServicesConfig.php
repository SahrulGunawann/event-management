<?php


namespace Google\Service\CloudFilestore;

class DirectoryServicesConfig extends \Google\Model
{
  protected $ldapType = LdapConfig::class;
  protected $ldapDataType = '';

  
  public function setLdap(LdapConfig $ldap)
  {
    $this->ldap = $ldap;
  }
  
  public function getLdap()
  {
    return $this->ldap;
  }
}


class_alias(DirectoryServicesConfig::class, 'Google_Service_CloudFilestore_DirectoryServicesConfig');
