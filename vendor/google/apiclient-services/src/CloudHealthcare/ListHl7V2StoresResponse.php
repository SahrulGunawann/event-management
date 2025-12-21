<?php


namespace Google\Service\CloudHealthcare;

class ListHl7V2StoresResponse extends \Google\Collection
{
  protected $collection_key = 'hl7V2Stores';
  protected $hl7V2StoresType = Hl7V2Store::class;
  protected $hl7V2StoresDataType = 'array';
  
  public $nextPageToken;

  
  public function setHl7V2Stores($hl7V2Stores)
  {
    $this->hl7V2Stores = $hl7V2Stores;
  }
  
  public function getHl7V2Stores()
  {
    return $this->hl7V2Stores;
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


class_alias(ListHl7V2StoresResponse::class, 'Google_Service_CloudHealthcare_ListHl7V2StoresResponse');
