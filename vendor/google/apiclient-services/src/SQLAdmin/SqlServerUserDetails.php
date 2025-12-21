<?php


namespace Google\Service\SQLAdmin;

class SqlServerUserDetails extends \Google\Collection
{
  protected $collection_key = 'serverRoles';
  
  public $disabled;
  
  public $serverRoles;

  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setServerRoles($serverRoles)
  {
    $this->serverRoles = $serverRoles;
  }
  
  public function getServerRoles()
  {
    return $this->serverRoles;
  }
}


class_alias(SqlServerUserDetails::class, 'Google_Service_SQLAdmin_SqlServerUserDetails');
