<?php


namespace Google\Service\BigQueryConnectionService;

class CloudSqlCredential extends \Google\Model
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


class_alias(CloudSqlCredential::class, 'Google_Service_BigQueryConnectionService_CloudSqlCredential');
