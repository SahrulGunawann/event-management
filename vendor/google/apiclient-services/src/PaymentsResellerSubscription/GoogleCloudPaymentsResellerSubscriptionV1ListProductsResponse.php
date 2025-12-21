<?php


namespace Google\Service\PaymentsResellerSubscription;

class GoogleCloudPaymentsResellerSubscriptionV1ListProductsResponse extends \Google\Collection
{
  protected $collection_key = 'products';
  
  public $nextPageToken;
  protected $productsType = GoogleCloudPaymentsResellerSubscriptionV1Product::class;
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


class_alias(GoogleCloudPaymentsResellerSubscriptionV1ListProductsResponse::class, 'Google_Service_PaymentsResellerSubscription_GoogleCloudPaymentsResellerSubscriptionV1ListProductsResponse');
