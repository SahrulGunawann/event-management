<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2SecretManagerCredential extends \Google\Model
{
  
  public $passwordSecretVersionName;
  
  public $username;

  
  public function setPasswordSecretVersionName($passwordSecretVersionName)
  {
    $this->passwordSecretVersionName = $passwordSecretVersionName;
  }
  
  public function getPasswordSecretVersionName()
  {
    return $this->passwordSecretVersionName;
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


class_alias(GooglePrivacyDlpV2SecretManagerCredential::class, 'Google_Service_DLP_GooglePrivacyDlpV2SecretManagerCredential');
