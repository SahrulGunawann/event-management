<?php


namespace Google\Service\PeopleService;

class BatchCreateContactsRequest extends \Google\Collection
{
  protected $collection_key = 'sources';
  protected $contactsType = ContactToCreate::class;
  protected $contactsDataType = 'array';
  
  public $readMask;
  
  public $sources;

  
  public function setContacts($contacts)
  {
    $this->contacts = $contacts;
  }
  
  public function getContacts()
  {
    return $this->contacts;
  }
  
  public function setReadMask($readMask)
  {
    $this->readMask = $readMask;
  }
  
  public function getReadMask()
  {
    return $this->readMask;
  }
  
  public function setSources($sources)
  {
    $this->sources = $sources;
  }
  
  public function getSources()
  {
    return $this->sources;
  }
}


class_alias(BatchCreateContactsRequest::class, 'Google_Service_PeopleService_BatchCreateContactsRequest');
