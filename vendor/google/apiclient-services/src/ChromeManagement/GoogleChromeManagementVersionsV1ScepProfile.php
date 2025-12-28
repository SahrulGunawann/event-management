<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementVersionsV1ScepProfile extends \Google\Collection
{
  protected $collection_key = 'subjectAltNames';
  
  public $certificateTemplateName;
  
  public $country;
  
  public $keyUsages;
  
  public $locality;
  
  public $organization;
  
  public $organizationalUnits;
  
  public $state;
  protected $subjectAltNamesType = GoogleChromeManagementVersionsV1SubjectAltName::class;
  protected $subjectAltNamesDataType = 'array';
  
  public $subjectCommonName;

  
  public function setCertificateTemplateName($certificateTemplateName)
  {
    $this->certificateTemplateName = $certificateTemplateName;
  }
  
  public function getCertificateTemplateName()
  {
    return $this->certificateTemplateName;
  }
  
  public function setCountry($country)
  {
    $this->country = $country;
  }
  
  public function getCountry()
  {
    return $this->country;
  }
  
  public function setKeyUsages($keyUsages)
  {
    $this->keyUsages = $keyUsages;
  }
  
  public function getKeyUsages()
  {
    return $this->keyUsages;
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
  
  public function setOrganizationalUnits($organizationalUnits)
  {
    $this->organizationalUnits = $organizationalUnits;
  }
  
  public function getOrganizationalUnits()
  {
    return $this->organizationalUnits;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setSubjectAltNames($subjectAltNames)
  {
    $this->subjectAltNames = $subjectAltNames;
  }
  
  public function getSubjectAltNames()
  {
    return $this->subjectAltNames;
  }
  
  public function setSubjectCommonName($subjectCommonName)
  {
    $this->subjectCommonName = $subjectCommonName;
  }
  
  public function getSubjectCommonName()
  {
    return $this->subjectCommonName;
  }
}


class_alias(GoogleChromeManagementVersionsV1ScepProfile::class, 'Google_Service_ChromeManagement_GoogleChromeManagementVersionsV1ScepProfile');
