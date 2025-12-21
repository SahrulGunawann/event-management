<?php


namespace Google\Service\Vault;

class ListHoldsResponse extends \Google\Collection
{
  protected $collection_key = 'holds';
  protected $holdsType = Hold::class;
  protected $holdsDataType = 'array';
  
  public $nextPageToken;

  
  public function setHolds($holds)
  {
    $this->holds = $holds;
  }
  
  public function getHolds()
  {
    return $this->holds;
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


class_alias(ListHoldsResponse::class, 'Google_Service_Vault_ListHoldsResponse');
