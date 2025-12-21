<?php


namespace Google\Service\CertificateAuthorityService;

class CertificateExtensionConstraints extends \Google\Collection
{
  protected $collection_key = 'knownExtensions';
  protected $additionalExtensionsType = ObjectId::class;
  protected $additionalExtensionsDataType = 'array';
  
  public $knownExtensions;

  
  public function setAdditionalExtensions($additionalExtensions)
  {
    $this->additionalExtensions = $additionalExtensions;
  }
  
  public function getAdditionalExtensions()
  {
    return $this->additionalExtensions;
  }
  
  public function setKnownExtensions($knownExtensions)
  {
    $this->knownExtensions = $knownExtensions;
  }
  
  public function getKnownExtensions()
  {
    return $this->knownExtensions;
  }
}


class_alias(CertificateExtensionConstraints::class, 'Google_Service_CertificateAuthorityService_CertificateExtensionConstraints');
