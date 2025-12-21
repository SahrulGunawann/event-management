<?php


namespace Google\Service\CertificateAuthorityService;

class X509Parameters extends \Google\Collection
{
  protected $collection_key = 'policyIds';
  protected $additionalExtensionsType = X509Extension::class;
  protected $additionalExtensionsDataType = 'array';
  
  public $aiaOcspServers;
  protected $caOptionsType = CaOptions::class;
  protected $caOptionsDataType = '';
  protected $keyUsageType = KeyUsage::class;
  protected $keyUsageDataType = '';
  protected $nameConstraintsType = NameConstraints::class;
  protected $nameConstraintsDataType = '';
  protected $policyIdsType = ObjectId::class;
  protected $policyIdsDataType = 'array';

  
  public function setAdditionalExtensions($additionalExtensions)
  {
    $this->additionalExtensions = $additionalExtensions;
  }
  
  public function getAdditionalExtensions()
  {
    return $this->additionalExtensions;
  }
  
  public function setAiaOcspServers($aiaOcspServers)
  {
    $this->aiaOcspServers = $aiaOcspServers;
  }
  
  public function getAiaOcspServers()
  {
    return $this->aiaOcspServers;
  }
  
  public function setCaOptions(CaOptions $caOptions)
  {
    $this->caOptions = $caOptions;
  }
  
  public function getCaOptions()
  {
    return $this->caOptions;
  }
  
  public function setKeyUsage(KeyUsage $keyUsage)
  {
    $this->keyUsage = $keyUsage;
  }
  
  public function getKeyUsage()
  {
    return $this->keyUsage;
  }
  
  public function setNameConstraints(NameConstraints $nameConstraints)
  {
    $this->nameConstraints = $nameConstraints;
  }
  
  public function getNameConstraints()
  {
    return $this->nameConstraints;
  }
  
  public function setPolicyIds($policyIds)
  {
    $this->policyIds = $policyIds;
  }
  
  public function getPolicyIds()
  {
    return $this->policyIds;
  }
}


class_alias(X509Parameters::class, 'Google_Service_CertificateAuthorityService_X509Parameters');
