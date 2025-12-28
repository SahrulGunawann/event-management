<?php


namespace Google\Service\CloudHealthcare;

class ListDicomStoresResponse extends \Google\Collection
{
  protected $collection_key = 'dicomStores';
  protected $dicomStoresType = DicomStore::class;
  protected $dicomStoresDataType = 'array';
  
  public $nextPageToken;

  
  public function setDicomStores($dicomStores)
  {
    $this->dicomStores = $dicomStores;
  }
  
  public function getDicomStores()
  {
    return $this->dicomStores;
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


class_alias(ListDicomStoresResponse::class, 'Google_Service_CloudHealthcare_ListDicomStoresResponse');
