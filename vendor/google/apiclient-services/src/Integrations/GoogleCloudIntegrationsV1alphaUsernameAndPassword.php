<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaUsernameAndPassword extends \Google\Model
{
  
  public $password;
  
  public $username;

  
  public function setPassword($password)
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


class_alias(GoogleCloudIntegrationsV1alphaUsernameAndPassword::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaUsernameAndPassword');
