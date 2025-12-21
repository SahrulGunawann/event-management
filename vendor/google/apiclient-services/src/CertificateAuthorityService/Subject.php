<?php


namespace Google\Service\CertificateAuthorityService;

class Subject extends \Google\Collection
{
  protected $collection_key = 'rdnSequence';
  
  public $commonName;
  
  public $countryCode;
  
  public $locality;
  
  public $organization;
  
  public $organizationalUnit;
  
  public $postalCode;
  
  public $province;
  protected $rdnSequenceType = RelativeDistinguishedName::class;
  protected $rdnSequenceDataType = 'array';
  
  public $streetAddress;

  
  public function setCommonName($commonName)
  {
    $this->commonName = $commonName;
  }
  
  public function getCommonName()
  {
    return $this->commonName;
  }
  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setLocality($locality)
  {
    $this->locality = $locality;
  }
  
  public function getLocality()
  {
    return $this->locality;
  }
  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
  
  public function setOrganizationalUnit($organizationalUnit)
  {
    $this->organizationalUnit = $organizationalUnit;
  }
  
  public function getOrganizationalUnit()
  {
    return $this->organizationalUnit;
  }
  
  public function setPostalCode($postalCode)
  {
    $this->postalCode = $postalCode;
  }
  
  public function getPostalCode()
  {
    return $this->postalCode;
  }
  
  public function setProvince($province)
  {
    $this->province = $province;
  }
  
  public function getProvince()
  {
    return $this->province;
  }
  
  public function setRdnSequence($rdnSequence)
  {
    $this->rdnSequence = $rdnSequence;
  }
  
  public function getRdnSequence()
  {
    return $this->rdnSequence;
  }
  
  public function setStreetAddress($streetAddress)
  {
    $this->streetAddress = $streetAddress;
  }
  
  public function getStreetAddress()
  {
    return $this->streetAddress;
  }
}


class_alias(Subject::class, 'Google_Service_CertificateAuthorityService_Subject');
