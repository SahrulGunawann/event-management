<?php


namespace Google\Service\Datastream;

class MongodbSslConfig extends \Google\Model
{
  
  public $caCertificate;
  
  public $caCertificateSet;
  
  public $clientCertificate;
  
  public $clientCertificateSet;
  
  public $clientKey;
  
  public $clientKeySet;
  
  public $secretManagerStoredClientKey;

  
  public function setCaCertificate($caCertificate)
  {
    $this->caCertificate = $caCertificate;
  }
  
  public function getCaCertificate()
  {
    return $this->caCertificate;
  }
  
  public function setCaCertificateSet($caCertificateSet)
  {
    $this->caCertificateSet = $caCertificateSet;
  }
  
  public function getCaCertificateSet()
  {
    return $this->caCertificateSet;
  }
  
  public function setClientCertificate($clientCertificate)
  {
    $this->clientCertificate = $clientCertificate;
  }
  
  public function getClientCertificate()
  {
    return $this->clientCertificate;
  }
  
  public function setClientCertificateSet($clientCertificateSet)
  {
    $this->clientCertificateSet = $clientCertificateSet;
  }
  
  public function getClientCertificateSet()
  {
    return $this->clientCertificateSet;
  }
  
  public function setClientKey($clientKey)
  {
    $this->clientKey = $clientKey;
  }
  
  public function getClientKey()
  {
    return $this->clientKey;
  }
  
  public function setClientKeySet($clientKeySet)
  {
    $this->clientKeySet = $clientKeySet;
  }
  
  public function getClientKeySet()
  {
    return $this->clientKeySet;
  }
  
  public function setSecretManagerStoredClientKey($secretManagerStoredClientKey)
  {
    $this->secretManagerStoredClientKey = $secretManagerStoredClientKey;
  }
  
  public function getSecretManagerStoredClientKey()
  {
    return $this->secretManagerStoredClientKey;
  }
}


class_alias(MongodbSslConfig::class, 'Google_Service_Datastream_MongodbSslConfig');
