<?php


namespace Google\Service\CertificateManager;

class TrustConfig extends \Google\Collection
{
  protected $collection_key = 'trustStores';
  protected $allowlistedCertificatesType = AllowlistedCertificate::class;
  protected $allowlistedCertificatesDataType = 'array';
  
  public $createTime;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  protected $spiffeTrustStoresType = TrustStore::class;
  protected $spiffeTrustStoresDataType = 'map';
  protected $trustStoresType = TrustStore::class;
  protected $trustStoresDataType = 'array';
  
  public $updateTime;

  
  public function setAllowlistedCertificates($allowlistedCertificates)
  {
    $this->allowlistedCertificates = $allowlistedCertificates;
  }
  
  public function getAllowlistedCertificates()
  {
    return $this->allowlistedCertificates;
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
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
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
  
  public function setSpiffeTrustStores($spiffeTrustStores)
  {
    $this->spiffeTrustStores = $spiffeTrustStores;
  }
  
  public function getSpiffeTrustStores()
  {
    return $this->spiffeTrustStores;
  }
  
  public function setTrustStores($trustStores)
  {
    $this->trustStores = $trustStores;
  }
  
  public function getTrustStores()
  {
    return $this->trustStores;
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


class_alias(TrustConfig::class, 'Google_Service_CertificateManager_TrustConfig');
