<?php


namespace Google\Service\AndroidPublisher;

class BatchUpdateOneTimeProductsResponse extends \Google\Collection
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


class_alias(BatchUpdateOneTimeProductsResponse::class, 'Google_Service_AndroidPublisher_BatchUpdateOneTimeProductsResponse');
