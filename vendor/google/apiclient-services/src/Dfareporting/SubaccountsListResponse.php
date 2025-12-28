<?php


namespace Google\Service\Dfareporting;

class SubaccountsListResponse extends \Google\Collection
{
  protected $collection_key = 'subaccounts';
  
  public $kind;
  
  public $nextPageToken;
  protected $subaccountsType = Subaccount::class;
  protected $subaccountsDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSubaccounts($subaccounts)
  {
    $this->subaccounts = $subaccounts;
  }
  
  public function getSubaccounts()
  {
    return $this->subaccounts;
  }
}


class_alias(SubaccountsListResponse::class, 'Google_Service_Dfareporting_SubaccountsListResponse');
