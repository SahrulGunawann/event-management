<?php


namespace Google\Service\ShoppingContent;

class ListAccountReturnCarrierResponse extends \Google\Collection
{
  protected $collection_key = 'accountReturnCarriers';
  protected $accountReturnCarriersType = AccountReturnCarrier::class;
  protected $accountReturnCarriersDataType = 'array';

  
  public function setAccountReturnCarriers($accountReturnCarriers)
  {
    $this->accountReturnCarriers = $accountReturnCarriers;
  }
  
  public function getAccountReturnCarriers()
  {
    return $this->accountReturnCarriers;
  }
}


class_alias(ListAccountReturnCarrierResponse::class, 'Google_Service_ShoppingContent_ListAccountReturnCarrierResponse');
