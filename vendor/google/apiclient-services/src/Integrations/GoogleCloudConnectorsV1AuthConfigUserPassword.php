<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1AuthConfigUserPassword extends \Google\Model
{
  protected $passwordType = GoogleCloudConnectorsV1Secret::class;
  protected $passwordDataType = '';
  
  public $username;

  
  public function setPassword(GoogleCloudConnectorsV1Secret $password)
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


class_alias(GoogleCloudConnectorsV1AuthConfigUserPassword::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1AuthConfigUserPassword');
