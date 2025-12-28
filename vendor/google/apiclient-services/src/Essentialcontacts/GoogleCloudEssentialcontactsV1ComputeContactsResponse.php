<?php


namespace Google\Service\Essentialcontacts;

class GoogleCloudEssentialcontactsV1ComputeContactsResponse extends \Google\Collection
{
  protected $collection_key = 'contacts';
  protected $contactsType = GoogleCloudEssentialcontactsV1Contact::class;
  protected $contactsDataType = 'array';
  
  public $nextPageToken;

  
  public function setContacts($contacts)
  {
    $this->contacts = $contacts;
  }
  
  public function getContacts()
  {
    return $this->contacts;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(GoogleCloudEssentialcontactsV1ComputeContactsResponse::class, 'Google_Service_Essentialcontacts_GoogleCloudEssentialcontactsV1ComputeContactsResponse');
