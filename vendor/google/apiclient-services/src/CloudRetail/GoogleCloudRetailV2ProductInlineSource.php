<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ProductInlineSource extends \Google\Collection
{
  protected $collection_key = 'products';
  protected $productsType = GoogleCloudRetailV2Product::class;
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


class_alias(GoogleCloudRetailV2ProductInlineSource::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ProductInlineSource');
