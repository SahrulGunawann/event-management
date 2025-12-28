<?php


namespace Google\Service\ShoppingContent;

class ProductId extends \Google\Model
{
  
  public $productId;

  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(ProductId::class, 'Google_Service_ShoppingContent_ProductId');
