<?php


namespace Google\Service\BigQueryConnectionService;

class ConnectorConfigurationUsernamePassword extends \Google\Model
{
  protected $passwordType = ConnectorConfigurationSecret::class;
  protected $passwordDataType = '';
  
  public $username;

  
  public function setPassword(ConnectorConfigurationSecret $password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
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


class_alias(ConnectorConfigurationUsernamePassword::class, 'Google_Service_BigQueryConnectionService_ConnectorConfigurationUsernamePassword');
