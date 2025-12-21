<?php


namespace Google\Service\SecurityCommandCenter;

class ContactDetails extends \Google\Collection
{
  protected $collection_key = 'contacts';
  protected $contactsType = Contact::class;
  protected $contactsDataType = 'array';

  
  public function setContacts($contacts)
  {
    $this->contacts = $contacts;
  }
  
  public function getContacts()
  {
    return $this->contacts;
  }
}


class_alias(ContactDetails::class, 'Google_Service_SecurityCommandCenter_ContactDetails');
