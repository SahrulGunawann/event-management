<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1ModifyEntryContactsRequest extends \Google\Model
{
  protected $contactsType = GoogleCloudDatacatalogV1Contacts::class;
  protected $contactsDataType = '';

  
  public function setContacts(GoogleCloudDatacatalogV1Contacts $contacts)
  {
    $this->contacts = $contacts;
  }
  
  public function getContacts()
  {
    return $this->contacts;
  }
}


class_alias(GoogleCloudDatacatalogV1ModifyEntryContactsRequest::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1ModifyEntryContactsRequest');
