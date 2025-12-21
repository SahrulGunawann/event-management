<?php


namespace Google\Service\CloudHealthcare;

class ListFhirStoresResponse extends \Google\Collection
{
  protected $collection_key = 'fhirStores';
  protected $fhirStoresType = FhirStore::class;
  protected $fhirStoresDataType = 'array';
  
  public $nextPageToken;

  
  public function setFhirStores($fhirStores)
  {
    $this->fhirStores = $fhirStores;
  }
  
  public function getFhirStores()
  {
    return $this->fhirStores;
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


class_alias(ListFhirStoresResponse::class, 'Google_Service_CloudHealthcare_ListFhirStoresResponse');
