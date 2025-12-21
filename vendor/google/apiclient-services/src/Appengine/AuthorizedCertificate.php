<?php


namespace Google\Service\Appengine;

class AuthorizedCertificate extends \Google\Collection
{
  protected $collection_key = 'visibleDomainMappings';
  protected $certificateRawDataType = CertificateRawData::class;
  protected $certificateRawDataDataType = '';
  
  public $displayName;
  
  public $domainMappingsCount;
  
  public $domainNames;
  
  public $expireTime;
  
  public $id;
  protected $managedCertificateType = ManagedCertificate::class;
  protected $managedCertificateDataType = '';
  
  public $name;
  
  public $visibleDomainMappings;

  
  public function setCertificateRawData(CertificateRawData $certificateRawData)
  {
    $this->certificateRawData = $certificateRawData;
  }
  
  public function getCertificateRawData()
  {
    return $this->certificateRawData;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDomainMappingsCount($domainMappingsCount)
  {
    $this->domainMappingsCount = $domainMappingsCount;
  }
  
  public function getDomainMappingsCount()
  {
    return $this->domainMappingsCount;
  }
  
  public function setDomainNames($domainNames)
  {
    $this->domainNames = $domainNames;
  }
  
  public function getDomainNames()
  {
    return $this->domainNames;
  }
  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setManagedCertificate(ManagedCertificate $managedCertificate)
  {
    $this->managedCertificate = $managedCertificate;
  }
  
  public function getManagedCertificate()
  {
    return $this->managedCertificate;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setVisibleDomainMappings($visibleDomainMappings)
  {
    $this->visibleDomainMappings = $visibleDomainMappings;
  }
  
  public function getVisibleDomainMappings()
  {
    return $this->visibleDomainMappings;
  }
}


class_alias(AuthorizedCertificate::class, 'Google_Service_Appengine_AuthorizedCertificate');
