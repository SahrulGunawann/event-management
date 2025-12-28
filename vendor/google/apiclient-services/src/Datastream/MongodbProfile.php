<?php


namespace Google\Service\Datastream;

class MongodbProfile extends \Google\Collection
{
  protected $collection_key = 'hostAddresses';
  
  public $additionalOptions;
  protected $hostAddressesType = HostAddress::class;
  protected $hostAddressesDataType = 'array';
  
  public $password;
  
  public $replicaSet;
  
  public $secretManagerStoredPassword;
  protected $srvConnectionFormatType = SrvConnectionFormat::class;
  protected $srvConnectionFormatDataType = '';
  protected $sslConfigType = MongodbSslConfig::class;
  protected $sslConfigDataType = '';
  protected $standardConnectionFormatType = StandardConnectionFormat::class;
  protected $standardConnectionFormatDataType = '';
  
  public $username;

  
  public function setAdditionalOptions($additionalOptions)
  {
    $this->additionalOptions = $additionalOptions;
  }
  
  public function getAdditionalOptions()
  {
    return $this->additionalOptions;
  }
  
  public function setHostAddresses($hostAddresses)
  {
    $this->hostAddresses = $hostAddresses;
  }
  
  public function getHostAddresses()
  {
    return $this->hostAddresses;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setReplicaSet($replicaSet)
  {
    $this->replicaSet = $replicaSet;
  }
  
  public function getReplicaSet()
  {
    return $this->replicaSet;
  }
  
  public function setSecretManagerStoredPassword($secretManagerStoredPassword)
  {
    $this->secretManagerStoredPassword = $secretManagerStoredPassword;
  }
  
  public function getSecretManagerStoredPassword()
  {
    return $this->secretManagerStoredPassword;
  }
  
  public function setSrvConnectionFormat(SrvConnectionFormat $srvConnectionFormat)
  {
    $this->srvConnectionFormat = $srvConnectionFormat;
  }
  
  public function getSrvConnectionFormat()
  {
    return $this->srvConnectionFormat;
  }
  
  public function setSslConfig(MongodbSslConfig $sslConfig)
  {
    $this->sslConfig = $sslConfig;
  }
  
  public function getSslConfig()
  {
    return $this->sslConfig;
  }
  
  public function setStandardConnectionFormat(StandardConnectionFormat $standardConnectionFormat)
  {
    $this->standardConnectionFormat = $standardConnectionFormat;
  }
  
  public function getStandardConnectionFormat()
  {
    return $this->standardConnectionFormat;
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


class_alias(MongodbProfile::class, 'Google_Service_Datastream_MongodbProfile');
