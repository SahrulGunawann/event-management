<?php


namespace Google\Service\PeopleService;

class Name extends \Google\Model
{
  
  public $displayName;
  
  public $displayNameLastFirst;
  
  public $familyName;
  
  public $givenName;
  
  public $honorificPrefix;
  
  public $honorificSuffix;
  protected $metadataType = FieldMetadata::class;
  protected $metadataDataType = '';
  
  public $middleName;
  
  public $phoneticFamilyName;
  
  public $phoneticFullName;
  
  public $phoneticGivenName;
  
  public $phoneticHonorificPrefix;
  
  public $phoneticHonorificSuffix;
  
  public $phoneticMiddleName;
  
  public $unstructuredName;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDisplayNameLastFirst($displayNameLastFirst)
  {
    $this->displayNameLastFirst = $displayNameLastFirst;
  }
  
  public function getDisplayNameLastFirst()
  {
    return $this->displayNameLastFirst;
  }
  
  public function setFamilyName($familyName)
  {
    $this->familyName = $familyName;
  }
  
  public function getFamilyName()
  {
    return $this->familyName;
  }
  
  public function setGivenName($givenName)
  {
    $this->givenName = $givenName;
  }
  
  public function getGivenName()
  {
    return $this->givenName;
  }
  
  public function setHonorificPrefix($honorificPrefix)
  {
    $this->honorificPrefix = $honorificPrefix;
  }
  
  public function getHonorificPrefix()
  {
    return $this->honorificPrefix;
  }
  
  public function setHonorificSuffix($honorificSuffix)
  {
    $this->honorificSuffix = $honorificSuffix;
  }
  
  public function getHonorificSuffix()
  {
    return $this->honorificSuffix;
  }
  
  public function setMetadata(FieldMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setMiddleName($middleName)
  {
    $this->middleName = $middleName;
  }
  
  public function getMiddleName()
  {
    return $this->middleName;
  }
  
  public function setPhoneticFamilyName($phoneticFamilyName)
  {
    $this->phoneticFamilyName = $phoneticFamilyName;
  }
  
  public function getPhoneticFamilyName()
  {
    return $this->phoneticFamilyName;
  }
  
  public function setPhoneticFullName($phoneticFullName)
  {
    $this->phoneticFullName = $phoneticFullName;
  }
  
  public function getPhoneticFullName()
  {
    return $this->phoneticFullName;
  }
  
  public function setPhoneticGivenName($phoneticGivenName)
  {
    $this->phoneticGivenName = $phoneticGivenName;
  }
  
  public function getPhoneticGivenName()
  {
    return $this->phoneticGivenName;
  }
  
  public function setPhoneticHonorificPrefix($phoneticHonorificPrefix)
  {
    $this->phoneticHonorificPrefix = $phoneticHonorificPrefix;
  }
  
  public function getPhoneticHonorificPrefix()
  {
    return $this->phoneticHonorificPrefix;
  }
  
  public function setPhoneticHonorificSuffix($phoneticHonorificSuffix)
  {
    $this->phoneticHonorificSuffix = $phoneticHonorificSuffix;
  }
  
  public function getPhoneticHonorificSuffix()
  {
    return $this->phoneticHonorificSuffix;
  }
  
  public function setPhoneticMiddleName($phoneticMiddleName)
  {
    $this->phoneticMiddleName = $phoneticMiddleName;
  }
  
  public function getPhoneticMiddleName()
  {
    return $this->phoneticMiddleName;
  }
  
  public function setUnstructuredName($unstructuredName)
  {
    $this->unstructuredName = $unstructuredName;
  }
  
  public function getUnstructuredName()
  {
    return $this->unstructuredName;
  }
}


class_alias(Name::class, 'Google_Service_PeopleService_Name');
