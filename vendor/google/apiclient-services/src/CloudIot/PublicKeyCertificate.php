<?php


namespace Google\Service\CloudIot;

class PublicKeyCertificate extends \Google\Model
{
  
  public $certificate;
  
  public $format;
  protected $x509DetailsType = X509CertificateDetails::class;
  protected $x509DetailsDataType = '';

  
  public function setCertificate($certificate)
  {
    $this->certificate = $certificate;
  }
  
  public function getCertificate()
  {
    return $this->certificate;
  }
  
  public function setFormat($format)
  {
    $this->format = $format;
  }
  
  public function getFormat()
  {
    return $this->format;
  }
  
  public function setX509Details(X509CertificateDetails $x509Details)
  {
    $this->x509Details = $x509Details;
  }
  
  public function getX509Details()
  {
    return $this->x509Details;
  }
}


class_alias(PublicKeyCertificate::class, 'Google_Service_CloudIot_PublicKeyCertificate');
