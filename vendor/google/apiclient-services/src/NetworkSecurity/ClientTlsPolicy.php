<?php


namespace Google\Service\NetworkSecurity;

class ClientTlsPolicy extends \Google\Collection
{
  protected $collection_key = 'serverValidationCa';
  protected $clientCertificateType = GoogleCloudNetworksecurityV1CertificateProvider::class;
  protected $clientCertificateDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $labels;
  
  public $name;
  protected $serverValidationCaType = ValidationCA::class;
  protected $serverValidationCaDataType = 'array';
  
  public $sni;
  
  public $updateTime;

  
  public function setClientCertificate(GoogleCloudNetworksecurityV1CertificateProvider $clientCertificate)
  {
    $this->clientCertificate = $clientCertificate;
  }
  
  public function getClientCertificate()
  {
    return $this->clientCertificate;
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setServerValidationCa($serverValidationCa)
  {
    $this->serverValidationCa = $serverValidationCa;
  }
  
  public function getServerValidationCa()
  {
    return $this->serverValidationCa;
  }
  
  public function setSni($sni)
  {
    $this->sni = $sni;
  }
  
  public function getSni()
  {
    return $this->sni;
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


class_alias(ClientTlsPolicy::class, 'Google_Service_NetworkSecurity_ClientTlsPolicy');
