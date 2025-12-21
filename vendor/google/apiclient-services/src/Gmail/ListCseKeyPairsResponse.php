<?php


namespace Google\Service\Gmail;

class ListCseKeyPairsResponse extends \Google\Collection
{
  protected $collection_key = 'cseKeyPairs';
  protected $cseKeyPairsType = CseKeyPair::class;
  protected $cseKeyPairsDataType = 'array';
  
  public $nextPageToken;

  
  public function setCseKeyPairs($cseKeyPairs)
  {
    $this->cseKeyPairs = $cseKeyPairs;
  }
  
  public function getCseKeyPairs()
  {
    return $this->cseKeyPairs;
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


class_alias(ListCseKeyPairsResponse::class, 'Google_Service_Gmail_ListCseKeyPairsResponse');
