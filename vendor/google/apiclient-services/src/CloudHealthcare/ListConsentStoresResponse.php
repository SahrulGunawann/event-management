<?php


namespace Google\Service\CloudHealthcare;

class ListConsentStoresResponse extends \Google\Collection
{
  protected $collection_key = 'consentStores';
  protected $consentStoresType = ConsentStore::class;
  protected $consentStoresDataType = 'array';
  
  public $nextPageToken;

  
  public function setConsentStores($consentStores)
  {
    $this->consentStores = $consentStores;
  }
  
  public function getConsentStores()
  {
    return $this->consentStores;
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


class_alias(ListConsentStoresResponse::class, 'Google_Service_CloudHealthcare_ListConsentStoresResponse');
