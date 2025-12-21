<?php


namespace Google\Service\AndroidPublisher;

class ListOneTimeProductsResponse extends \Google\Collection
{
  protected $collection_key = 'oneTimeProducts';
  
  public $nextPageToken;
  protected $oneTimeProductsType = OneTimeProduct::class;
  protected $oneTimeProductsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setOneTimeProducts($oneTimeProducts)
  {
    $this->oneTimeProducts = $oneTimeProducts;
  }
  
  public function getOneTimeProducts()
  {
    return $this->oneTimeProducts;
  }
}


class_alias(ListOneTimeProductsResponse::class, 'Google_Service_AndroidPublisher_ListOneTimeProductsResponse');
