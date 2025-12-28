<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickCommonPerson extends \Google\Model
{
  protected $birthdayType = EnterpriseTopazSidekickCommonPersonBirthday::class;
  protected $birthdayDataType = '';
  
  public $cellPhone;
  
  public $department;
  
  public $deskLocation;
  
  public $deskPhone;
  
  public $displayName;
  
  public $email;
  
  public $familyName;
  
  public $fullAddress;
  
  public $gaiaId;
  
  public $givenName;
  
  public $jobTitle;
  protected $managerType = EnterpriseTopazSidekickCommonPerson::class;
  protected $managerDataType = '';
  
  public $obfuscatedId;
  
  public $photoUrl;
  
  public $streetAddress;

  
  public function setBirthday(EnterpriseTopazSidekickCommonPersonBirthday $birthday)
  {
    $this->birthday = $birthday;
  }
  
  public function getBirthday()
  {
    return $this->birthday;
  }
  
  public function setCellPhone($cellPhone)
  {
    $this->cellPhone = $cellPhone;
  }
  
  public function getCellPhone()
  {
    return $this->cellPhone;
  }
  
  public function setDepartment($department)
  {
    $this->department = $department;
  }
  
  public function getDepartment()
  {
    return $this->department;
  }
  
  public function setDeskLocation($deskLocation)
  {
    $this->deskLocation = $deskLocation;
  }
  
  public function getDeskLocation()
  {
    return $this->deskLocation;
  }
  
  public function setDeskPhone($deskPhone)
  {
    $this->deskPhone = $deskPhone;
  }
  
  public function getDeskPhone()
  {
    return $this->deskPhone;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEmail($email)
  {
    $this->email = $email;
  }
  
  public function getEmail()
  {
    return $this->email;
  }
  
  public function setFamilyName($familyName)
  {
    $this->familyName = $familyName;
  }
  
  public function getFamilyName()
  {
    return $this->familyName;
  }
  
  public function setFullAddress($fullAddress)
  {
    $this->fullAddress = $fullAddress;
  }
  
  public function getFullAddress()
  {
    return $this->fullAddress;
  }
  
  public function setGaiaId($gaiaId)
  {
    $this->gaiaId = $gaiaId;
  }
  
  public function getGaiaId()
  {
    return $this->gaiaId;
  }
  
  public function setGivenName($givenName)
  {
    $this->givenName = $givenName;
  }
  
  public function getGivenName()
  {
    return $this->givenName;
  }
  
  public function setJobTitle($jobTitle)
  {
    $this->jobTitle = $jobTitle;
  }
  
  public function getJobTitle()
  {
    return $this->jobTitle;
  }
  
  public function setManager(EnterpriseTopazSidekickCommonPerson $manager)
  {
    $this->manager = $manager;
  }
  
  public function getManager()
  {
    return $this->manager;
  }
  
  public function setObfuscatedId($obfuscatedId)
  {
    $this->obfuscatedId = $obfuscatedId;
  }
  
  public function getObfuscatedId()
  {
    return $this->obfuscatedId;
  }
  
  public function setPhotoUrl($photoUrl)
  {
    $this->photoUrl = $photoUrl;
  }
  
  public function getPhotoUrl()
  {
    return $this->photoUrl;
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


class_alias(EnterpriseTopazSidekickCommonPerson::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickCommonPerson');
