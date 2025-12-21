<?php


namespace Google\Service\APIhub;

class GoogleCloudApihubV1UserPasswordConfig extends \Google\Model
{
  protected $passwordType = GoogleCloudApihubV1Secret::class;
  protected $passwordDataType = '';
  
  public $username;

  
  public function setPassword(GoogleCloudApihubV1Secret $password)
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


class_alias(GoogleCloudApihubV1UserPasswordConfig::class, 'Google_Service_APIhub_GoogleCloudApihubV1UserPasswordConfig');
