<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1ListProductsResponse extends \Google\Collection
{
  protected $collection_key = 'products';
  
  public $nextPageToken;
  protected $productsType = GoogleCloudChannelV1Product::class;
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


class_alias(GoogleCloudChannelV1ListProductsResponse::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1ListProductsResponse');
