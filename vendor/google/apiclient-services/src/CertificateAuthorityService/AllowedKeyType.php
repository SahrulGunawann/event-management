<?php


namespace Google\Service\CertificateAuthorityService;

class AllowedKeyType extends \Google\Model
{
  protected $ellipticCurveType = EcKeyType::class;
  protected $ellipticCurveDataType = '';
  protected $rsaType = RsaKeyType::class;
  protected $rsaDataType = '';

  
  public function setEllipticCurve(EcKeyType $ellipticCurve)
  {
    $this->ellipticCurve = $ellipticCurve;
  }
  
  public function getEllipticCurve()
  {
    return $this->ellipticCurve;
  }
  
  public function setRsa(RsaKeyType $rsa)
  {
    $this->rsa = $rsa;
  }
  
  public function getRsa()
  {
    return $this->rsa;
  }
}


class_alias(AllowedKeyType::class, 'Google_Service_CertificateAuthorityService_AllowedKeyType');
