<?php


namespace Google\Service\DisplayVideo;

class ContactInfoList extends \Google\Collection
{
  protected $collection_key = 'contactInfos';
  protected $consentType = Consent::class;
  protected $consentDataType = '';
  protected $contactInfosType = ContactInfo::class;
  protected $contactInfosDataType = 'array';

  
  public function setConsent(Consent $consent)
  {
    $this->consent = $consent;
  }
  
  public function getConsent()
  {
    return $this->consent;
  }
  
  public function setContactInfos($contactInfos)
  {
    $this->contactInfos = $contactInfos;
  }
  
  public function getContactInfos()
  {
    return $this->contactInfos;
  }
}


class_alias(ContactInfoList::class, 'Google_Service_DisplayVideo_ContactInfoList');
