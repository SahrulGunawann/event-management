<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1HttpConfig extends \Google\Model
{
  
  public $proxySecretVersionName;

  
  public function setProxySecretVersionName($proxySecretVersionName)
  {
    $this->proxySecretVersionName = $proxySecretVersionName;
  }
  
  public function getProxySecretVersionName()
  {
    return $this->proxySecretVersionName;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1HttpConfig::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1HttpConfig');
