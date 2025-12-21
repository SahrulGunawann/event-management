<?php


namespace Google\Service\CertificateAuthorityService;

class RsaKeyType extends \Google\Model
{
  
  public $maxModulusSize;
  
  public $minModulusSize;

  
  public function setMaxModulusSize($maxModulusSize)
  {
    $this->maxModulusSize = $maxModulusSize;
  }
  
  public function getMaxModulusSize()
  {
    return $this->maxModulusSize;
  }
  
  public function setMinModulusSize($minModulusSize)
  {
    $this->minModulusSize = $minModulusSize;
  }
  
  public function getMinModulusSize()
  {
    return $this->minModulusSize;
  }
}


class_alias(RsaKeyType::class, 'Google_Service_CertificateAuthorityService_RsaKeyType');
