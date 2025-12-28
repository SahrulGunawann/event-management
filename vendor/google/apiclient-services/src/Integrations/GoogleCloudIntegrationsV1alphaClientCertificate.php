<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaClientCertificate extends \Google\Model
{
  
  public $encryptedPrivateKey;
  
  public $passphrase;
  
  public $sslCertificate;

  
  public function setEncryptedPrivateKey($encryptedPrivateKey)
  {
    $this->encryptedPrivateKey = $encryptedPrivateKey;
  }
  
  public function getEncryptedPrivateKey()
  {
    return $this->encryptedPrivateKey;
  }
  
  public function setPassphrase($passphrase)
  {
    $this->passphrase = $passphrase;
  }
  
  public function getPassphrase()
  {
    return $this->passphrase;
  }
  
  public function setSslCertificate($sslCertificate)
  {
    $this->sslCertificate = $sslCertificate;
  }
  
  public function getSslCertificate()
  {
    return $this->sslCertificate;
  }
}


class_alias(GoogleCloudIntegrationsV1alphaClientCertificate::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaClientCertificate');
