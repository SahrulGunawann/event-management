<?php


namespace Google\Service\CertificateAuthorityService;

class CaOptions extends \Google\Model
{
  
  public $isCa;
  
  public $maxIssuerPathLength;

  
  public function setIsCa($isCa)
  {
    $this->isCa = $isCa;
  }
  
  public function getIsCa()
  {
    return $this->isCa;
  }
  
  public function setMaxIssuerPathLength($maxIssuerPathLength)
  {
    $this->maxIssuerPathLength = $maxIssuerPathLength;
  }
  
  public function getMaxIssuerPathLength()
  {
    return $this->maxIssuerPathLength;
  }
}


class_alias(CaOptions::class, 'Google_Service_CertificateAuthorityService_CaOptions');
