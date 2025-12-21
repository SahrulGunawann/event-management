<?php


namespace Google\Service\CloudDomains;

class ContactSettings extends \Google\Model
{
  
  public const PRIVACY_CONTACT_PRIVACY_UNSPECIFIED = 'CONTACT_PRIVACY_UNSPECIFIED';
  
  public const PRIVACY_PUBLIC_CONTACT_DATA = 'PUBLIC_CONTACT_DATA';
  
  public const PRIVACY_PRIVATE_CONTACT_DATA = 'PRIVATE_CONTACT_DATA';
  
  public const PRIVACY_REDACTED_CONTACT_DATA = 'REDACTED_CONTACT_DATA';
  protected $adminContactType = Contact::class;
  protected $adminContactDataType = '';
  
  public $privacy;
  protected $registrantContactType = Contact::class;
  protected $registrantContactDataType = '';
  protected $technicalContactType = Contact::class;
  protected $technicalContactDataType = '';

  
  public function setAdminContact(Contact $adminContact)
  {
    $this->adminContact = $adminContact;
  }
  
  public function getAdminContact()
  {
    return $this->adminContact;
  }
  
  public function setPrivacy($privacy)
  {
    $this->privacy = $privacy;
  }
  
  public function getPrivacy()
  {
    return $this->privacy;
  }
  
  public function setRegistrantContact(Contact $registrantContact)
  {
    $this->registrantContact = $registrantContact;
  }
  
  public function getRegistrantContact()
  {
    return $this->registrantContact;
  }
  
  public function setTechnicalContact(Contact $technicalContact)
  {
    $this->technicalContact = $technicalContact;
  }
  
  public function getTechnicalContact()
  {
    return $this->technicalContact;
  }
}


class_alias(ContactSettings::class, 'Google_Service_CloudDomains_ContactSettings');
