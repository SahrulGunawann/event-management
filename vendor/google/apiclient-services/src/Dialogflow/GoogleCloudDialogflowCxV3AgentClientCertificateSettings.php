<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3AgentClientCertificateSettings extends \Google\Model
{
  
  public $passphrase;
  
  public $privateKey;
  
  public $sslCertificate;

  
  public function setPassphrase($passphrase)
  {
    $this->passphrase = $passphrase;
  }
  
  public function getPassphrase()
  {
    return $this->passphrase;
  }
  
  public function setPrivateKey($privateKey)
  {
    $this->privateKey = $privateKey;
  }
  
  public function getPrivateKey()
  {
    return $this->privateKey;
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


class_alias(GoogleCloudDialogflowCxV3AgentClientCertificateSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3AgentClientCertificateSettings');
