<?php


namespace Google\Service\CertificateAuthorityService;

class SubordinateConfig extends \Google\Model
{
  
  public $certificateAuthority;
  protected $pemIssuerChainType = SubordinateConfigChain::class;
  protected $pemIssuerChainDataType = '';

  
  public function setCertificateAuthority($certificateAuthority)
  {
    $this->certificateAuthority = $certificateAuthority;
  }
  
  public function getCertificateAuthority()
  {
    return $this->certificateAuthority;
  }
  
  public function setPemIssuerChain(SubordinateConfigChain $pemIssuerChain)
  {
    $this->pemIssuerChain = $pemIssuerChain;
  }
  
  public function getPemIssuerChain()
  {
    return $this->pemIssuerChain;
  }
}


class_alias(SubordinateConfig::class, 'Google_Service_CertificateAuthorityService_SubordinateConfig');
