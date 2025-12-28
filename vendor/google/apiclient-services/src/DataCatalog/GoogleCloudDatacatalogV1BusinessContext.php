<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1BusinessContext extends \Google\Model
{
  protected $contactsType = GoogleCloudDatacatalogV1Contacts::class;
  protected $contactsDataType = '';
  protected $entryOverviewType = GoogleCloudDatacatalogV1EntryOverview::class;
  protected $entryOverviewDataType = '';

  
  public function setContacts(GoogleCloudDatacatalogV1Contacts $contacts)
  {
    $this->contacts = $contacts;
  }
  
  public function getContacts()
  {
    return $this->contacts;
  }
  
  public function setEntryOverview(GoogleCloudDatacatalogV1EntryOverview $entryOverview)
  {
    $this->entryOverview = $entryOverview;
  }
  
  public function getEntryOverview()
  {
    return $this->entryOverview;
  }
}


class_alias(GoogleCloudDatacatalogV1BusinessContext::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1BusinessContext');
