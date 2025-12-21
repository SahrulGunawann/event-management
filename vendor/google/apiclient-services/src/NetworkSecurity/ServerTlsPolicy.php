<?php


namespace Google\Service\NetworkSecurity;

class ServerTlsPolicy extends \Google\Model
{
  
  public $allowOpen;
  
  public $createTime;
  
  public $description;
  
  public $labels;
  protected $mtlsPolicyType = MTLSPolicy::class;
  protected $mtlsPolicyDataType = '';
  
  public $name;
  protected $serverCertificateType = GoogleCloudNetworksecurityV1CertificateProvider::class;
  protected $serverCertificateDataType = '';
  
  public $updateTime;

  
  public function setAllowOpen($allowOpen)
  {
    $this->allowOpen = $allowOpen;
  }
  
  public function getAllowOpen()
  {
    return $this->allowOpen;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMtlsPolicy(MTLSPolicy $mtlsPolicy)
  {
    $this->mtlsPolicy = $mtlsPolicy;
  }
  
  public function getMtlsPolicy()
  {
    return $this->mtlsPolicy;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServerCertificate(GoogleCloudNetworksecurityV1CertificateProvider $serverCertificate)
  {
    $this->serverCertificate = $serverCertificate;
  }
  
  public function getServerCertificate()
  {
    return $this->serverCertificate;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ServerTlsPolicy::class, 'Google_Service_NetworkSecurity_ServerTlsPolicy');
