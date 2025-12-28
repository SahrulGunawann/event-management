<?php


namespace Google\Service\Gmail;

class ListCseIdentitiesResponse extends \Google\Collection
{
  protected $collection_key = 'cseIdentities';
  protected $cseIdentitiesType = CseIdentity::class;
  protected $cseIdentitiesDataType = 'array';
  
  public $nextPageToken;

  
  public function setCseIdentities($cseIdentities)
  {
    $this->cseIdentities = $cseIdentities;
  }
  
  public function getCseIdentities()
  {
    return $this->cseIdentities;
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


class_alias(ListCseIdentitiesResponse::class, 'Google_Service_Gmail_ListCseIdentitiesResponse');
