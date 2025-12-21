<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2Database extends \Google\Collection
{
  protected $collection_key = 'grantees';
  
  public $displayName;
  
  public $grantees;
  
  public $name;
  
  public $query;
  
  public $userName;
  
  public $version;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGrantees($grantees)
  {
    $this->grantees = $grantees;
  }
  
  public function getGrantees()
  {
    return $this->grantees;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setQuery($query)
  {
    $this->query = $query;
  }
  
  public function getQuery()
  {
    return $this->query;
  }
  
  public function setUserName($userName)
  {
    $this->userName = $userName;
  }
  
  public function getUserName()
  {
    return $this->userName;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(GoogleCloudSecuritycenterV2Database::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2Database');
