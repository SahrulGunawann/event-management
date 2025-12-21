<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdatePurchaseOptionStatesResponse extends \Google\Collection
{
  protected $collection_key = 'oneTimeProducts';
  protected $oneTimeProductsType = OneTimeProduct::class;
  protected $oneTimeProductsDataType = 'array';

  
  public function setOneTimeProducts($oneTimeProducts)
  {
    $this->oneTimeProducts = $oneTimeProducts;
  }
  
  public function getOneTimeProducts()
  {
    return $this->oneTimeProducts;
  }
}


class_alias(BatchUpdatePurchaseOptionStatesResponse::class, 'Google_Service_AndroidPublisher_BatchUpdatePurchaseOptionStatesResponse');
