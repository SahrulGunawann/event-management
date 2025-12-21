<?php


namespace Google\Service\PeopleService;

class BatchUpdateContactsRequest extends \Google\Collection
{
  protected $collection_key = 'sources';
  protected $contactsType = Person::class;
  protected $contactsDataType = 'map';
  
  public $readMask;
  
  public $sources;
  
  public $updateMask;

  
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
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(BatchUpdateContactsRequest::class, 'Google_Service_PeopleService_BatchUpdateContactsRequest');
