<?php


namespace Google\Service\ShoppingContent;

class SettlementTransactionAmountCommission extends \Google\Model
{
  
  public $category;
  
  public $rate;

  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setRate($rate)
  {
    $this->rate = $rate;
  }
  
  public function getRate()
  {
    return $this->rate;
  }
}


class_alias(SettlementTransactionAmountCommission::class, 'Google_Service_ShoppingContent_SettlementTransactionAmountCommission');
