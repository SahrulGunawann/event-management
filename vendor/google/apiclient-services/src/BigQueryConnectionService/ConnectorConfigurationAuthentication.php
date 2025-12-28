<?php


namespace Google\Service\BigQueryConnectionService;

class ConnectorConfigurationAuthentication extends \Google\Model
{
  
  public $serviceAccount;
  protected $usernamePasswordType = ConnectorConfigurationUsernamePassword::class;
  protected $usernamePasswordDataType = '';

  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setUsernamePassword(ConnectorConfigurationUsernamePassword $usernamePassword)
  {
    $this->usernamePassword = $usernamePassword;
  }
  
  public function getUsernamePassword()
  {
    return $this->usernamePassword;
  }
}


class_alias(ConnectorConfigurationAuthentication::class, 'Google_Service_BigQueryConnectionService_ConnectorConfigurationAuthentication');
