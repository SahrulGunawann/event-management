<?php


namespace Google\Service\CloudAlloyDBAdmin;

class SslConfig extends \Google\Model
{
  
  public const CA_SOURCE_CA_SOURCE_UNSPECIFIED = 'CA_SOURCE_UNSPECIFIED';
  
  public const CA_SOURCE_CA_SOURCE_MANAGED = 'CA_SOURCE_MANAGED';
  
  public const SSL_MODE_SSL_MODE_UNSPECIFIED = 'SSL_MODE_UNSPECIFIED';
  
  public const SSL_MODE_SSL_MODE_ALLOW = 'SSL_MODE_ALLOW';
  
  public const SSL_MODE_SSL_MODE_REQUIRE = 'SSL_MODE_REQUIRE';
  
  public const SSL_MODE_SSL_MODE_VERIFY_CA = 'SSL_MODE_VERIFY_CA';
  
  public const SSL_MODE_ALLOW_UNENCRYPTED_AND_ENCRYPTED = 'ALLOW_UNENCRYPTED_AND_ENCRYPTED';
  
  public const SSL_MODE_ENCRYPTED_ONLY = 'ENCRYPTED_ONLY';
  
  public $caSource;
  
  public $sslMode;

  
  public function setCaSource($caSource)
  {
    $this->caSource = $caSource;
  }
  
  public function getCaSource()
  {
    return $this->caSource;
  }
  
  public function setSslMode($sslMode)
  {
    $this->sslMode = $sslMode;
  }
  
  public function getSslMode()
  {
    return $this->sslMode;
  }
}


class_alias(SslConfig::class, 'Google_Service_CloudAlloyDBAdmin_SslConfig');
