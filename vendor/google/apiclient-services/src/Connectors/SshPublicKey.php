<?php


namespace Google\Service\Connectors;

class SshPublicKey extends \Google\Model
{
  
  public $certType;
  protected $passwordType = Secret::class;
  protected $passwordDataType = '';
  protected $sshClientCertType = Secret::class;
  protected $sshClientCertDataType = '';
  protected $sshClientCertPassType = Secret::class;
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
  
  public function setPassword(Secret $password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setSshClientCert(Secret $sshClientCert)
  {
    $this->sshClientCert = $sshClientCert;
  }
  
  public function getSshClientCert()
  {
    return $this->sshClientCert;
  }
  
  public function setSshClientCertPass(Secret $sshClientCertPass)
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


class_alias(SshPublicKey::class, 'Google_Service_Connectors_SshPublicKey');
