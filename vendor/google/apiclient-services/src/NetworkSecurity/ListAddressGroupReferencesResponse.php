<?php


namespace Google\Service\NetworkSecurity;

class ListAddressGroupReferencesResponse extends \Google\Collection
{
  protected $collection_key = 'addressGroupReferences';
  protected $addressGroupReferencesType = ListAddressGroupReferencesResponseAddressGroupReference::class;
  protected $addressGroupReferencesDataType = 'array';
  
  public $nextPageToken;

  
  public function setAddressGroupReferences($addressGroupReferences)
  {
    $this->addressGroupReferences = $addressGroupReferences;
  }
  
  public function getAddressGroupReferences()
  {
    return $this->addressGroupReferences;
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


class_alias(ListAddressGroupReferencesResponse::class, 'Google_Service_NetworkSecurity_ListAddressGroupReferencesResponse');
