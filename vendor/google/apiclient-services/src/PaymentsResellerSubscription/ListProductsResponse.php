<?php


namespace Google\Service\PaymentsResellerSubscription;

class ListProductsResponse extends \Google\Collection
{
  protected $collection_key = 'products';
  
  public $nextPageToken;
  protected $productsType = Product::class;
  protected $productsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
}


class_alias(ListProductsResponse::class, 'Google_Service_PaymentsResellerSubscription_ListProductsResponse');
