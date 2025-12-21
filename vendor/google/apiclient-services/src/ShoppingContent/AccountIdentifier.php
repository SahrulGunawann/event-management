<?php


namespace Google\Service\ShoppingContent;

class AccountIdentifier extends \Google\Model
{
  
  public $aggregatorId;
  
  public $merchantId;

  
  public function setAggregatorId($aggregatorId)
  {
    $this->aggregatorId = $aggregatorId;
  }
  
  public function getAggregatorId()
  {
    return $this->aggregatorId;
  }
  
  public function setMerchantId($merchantId)
  {
    $this->merchantId = $merchantId;
  }
  
  public function getMerchantId()
  {
    return $this->merchantId;
  }
}


class_alias(AccountIdentifier::class, 'Google_Service_ShoppingContent_AccountIdentifier');
