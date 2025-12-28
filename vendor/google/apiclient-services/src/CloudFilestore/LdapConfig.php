<?php


namespace Google\Service\CloudFilestore;

class LdapConfig extends \Google\Collection
{
  protected $collection_key = 'servers';
  
  public $domain;
  
  public $groupsOu;
  
  public $servers;
  
  public $usersOu;

  
  public function setDomain($domain)
  {
    $this->domain = $domain;
  }
  
  public function getDomain()
  {
    return $this->domain;
  }
  
  public function setGroupsOu($groupsOu)
  {
    $this->groupsOu = $groupsOu;
  }
  
  public function getGroupsOu()
  {
    return $this->groupsOu;
  }
  
  public function setServers($servers)
  {
    $this->servers = $servers;
  }
  
  public function getServers()
  {
    return $this->servers;
  }
  
  public function setUsersOu($usersOu)
  {
    $this->usersOu = $usersOu;
  }
  
  public function getUsersOu()
  {
    return $this->usersOu;
  }
}


class_alias(LdapConfig::class, 'Google_Service_CloudFilestore_LdapConfig');
