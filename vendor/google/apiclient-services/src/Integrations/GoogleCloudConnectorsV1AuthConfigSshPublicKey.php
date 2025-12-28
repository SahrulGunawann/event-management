<?php


namespace Google\Service\Integrations;

class GoogleCloudConnectorsV1AuthConfigSshPublicKey extends \Google\Model
{
  
  public $certType;
  protected $sshClientCertType = GoogleCloudConnectorsV1Secret::class;
  protected $sshClientCertDataType = '';
  protected $sshClientCertPassType = GoogleCloudConnectorsV1Secret::class;
  protected $sshClientCertPassDataType = '';
  
  public $username;

  
  public function setCertType($certType)
  {
    $this->certType = $certType;
  }
  
  public function getCertType()
  {
    return $this->certType;
  }
  
  public function setSshClientCert(GoogleCloudConnectorsV1Secret $sshClientCert)
  {
    $this->sshClientCert = $sshClientCert;
  }
  
  public function getSshClientCert()
  {
    return $this->sshClientCert;
  }
  
  public function setSshClientCertPass(GoogleCloudConnectorsV1Secret $sshClientCertPass)
  {
    $this->sshClientCertPass = $sshClientCertPass;
  }
  
  public function getSshClientCertPass()
  {
    return $this->sshClientCertPass;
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


class_alias(GoogleCloudConnectorsV1AuthConfigSshPublicKey::class, 'Google_Service_Integrations_GoogleCloudConnectorsV1AuthConfigSshPublicKey');
