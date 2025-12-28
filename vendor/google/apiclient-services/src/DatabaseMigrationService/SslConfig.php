<?php


namespace Google\Service\DatabaseMigrationService;

class SslConfig extends \Google\Model
{
  
  public const TYPE_SSL_TYPE_UNSPECIFIED = 'SSL_TYPE_UNSPECIFIED';
  
  public const TYPE_SERVER_ONLY = 'SERVER_ONLY';
  
  public const TYPE_SERVER_CLIENT = 'SERVER_CLIENT';
  
  public const TYPE_REQUIRED = 'REQUIRED';
  
  public const TYPE_NONE = 'NONE';
  
  public $caCertificate;
  
  public $clientCertificate;
  
  public $clientKey;
  
  public $sslFlags;
  
  public $type;

  
  public function setCaCertificate($caCertificate)
  {
    $this->caCertificate = $caCertificate;
  }
  
  public function getCaCertificate()
  {
    return $this->caCertificate;
  }
  
  public function setClientCertificate($clientCertificate)
  {
    $this->clientCertificate = $clientCertificate;
  }
  
  public function getClientCertificate()
  {
    return $this->clientCertificate;
  }
  
  public function setClientKey($clientKey)
  {
    $this->clientKey = $clientKey;
  }
  
  public function getClientKey()
  {
    return $this->clientKey;
  }
  
  public function setSslFlags($sslFlags)
  {
    $this->sslFlags = $sslFlags;
  }
  
  public function getSslFlags()
  {
    return $this->sslFlags;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(SslConfig::class, 'Google_Service_DatabaseMigrationService_SslConfig');
