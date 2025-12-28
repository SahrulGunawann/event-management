<?php


namespace Google\Service\CloudSearch;

class Person extends \Google\Collection
{
  protected $collection_key = 'photos';
  protected $emailAddressesType = EmailAddress::class;
  protected $emailAddressesDataType = 'array';
  
  public $name;
  
  public $obfuscatedId;
  protected $personNamesType = Name::class;
  protected $personNamesDataType = 'array';
  protected $phoneNumbersType = PhoneNumber::class;
  protected $phoneNumbersDataType = 'array';
  protected $photosType = Photo::class;
  protected $photosDataType = 'array';

  
  public function setEmailAddresses($emailAddresses)
  {
    $this->emailAddresses = $emailAddresses;
  }
  
  public function getEmailAddresses()
  {
    return $this->emailAddresses;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setObfuscatedId($obfuscatedId)
  {
    $this->obfuscatedId = $obfuscatedId;
  }
  
  public function getObfuscatedId()
  {
    return $this->obfuscatedId;
  }
  
  public function setPersonNames($personNames)
  {
    $this->personNames = $personNames;
  }
  
  public function getPersonNames()
  {
    return $this->personNames;
  }
  
  public function setPhoneNumbers($phoneNumbers)
  {
    $this->phoneNumbers = $phoneNumbers;
  }
  
  public function getPhoneNumbers()
  {
    return $this->phoneNumbers;
  }
  
  public function setPhotos($photos)
  {
    $this->photos = $photos;
  }
  
  public function getPhotos()
  {
    return $this->photos;
  }
}


class_alias(Person::class, 'Google_Service_CloudSearch_Person');
