<?php


namespace Google\Service\AdExchangeBuyer;

class GetOffersResponse extends \Google\Collection
{
  protected $collection_key = 'products';
  protected $productsType = Product::class;
  protected $productsDataType = 'array';

  
  public function setProducts($products)
  {
    $this->products = $products;
  }
  
  public function getProducts()
  {
    return $this->products;
  }
}


class_alias(GetOffersResponse::class, 'Google_Service_AdExchangeBuyer_GetOffersResponse');
