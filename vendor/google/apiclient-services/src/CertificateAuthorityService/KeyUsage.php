<?php


namespace Google\Service\CertificateAuthorityService;

class KeyUsage extends \Google\Collection
{
  protected $collection_key = 'unknownExtendedKeyUsages';
  protected $baseKeyUsageType = KeyUsageOptions::class;
  protected $baseKeyUsageDataType = '';
  protected $extendedKeyUsageType = ExtendedKeyUsageOptions::class;
  protected $extendedKeyUsageDataType = '';
  protected $unknownExtendedKeyUsagesType = ObjectId::class;
  protected $unknownExtendedKeyUsagesDataType = 'array';

  
  public function setBaseKeyUsage(KeyUsageOptions $baseKeyUsage)
  {
    $this->baseKeyUsage = $baseKeyUsage;
  }
  
  public function getBaseKeyUsage()
  {
    return $this->baseKeyUsage;
  }
  
  public function setExtendedKeyUsage(ExtendedKeyUsageOptions $extendedKeyUsage)
  {
    $this->extendedKeyUsage = $extendedKeyUsage;
  }
  
  public function getExtendedKeyUsage()
  {
    return $this->extendedKeyUsage;
  }
  
  public function setUnknownExtendedKeyUsages($unknownExtendedKeyUsages)
  {
    $this->unknownExtendedKeyUsages = $unknownExtendedKeyUsages;
  }
  
  public function getUnknownExtendedKeyUsages()
  {
    return $this->unknownExtendedKeyUsages;
  }
}


class_alias(KeyUsage::class, 'Google_Service_CertificateAuthorityService_KeyUsage');
