<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ContactDetails extends \Google\Collection
{
  protected $collection_key = 'contacts';
  protected $contactsType = GoogleCloudSecuritycenterV2Contact::class;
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


class_alias(GoogleCloudSecuritycenterV2ContactDetails::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ContactDetails');
