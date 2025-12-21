<?php


namespace Google\Service\Vision;

class PurgeProductsRequest extends \Google\Model
{
  
  public $deleteOrphanProducts;
  
  public $force;
  protected $productSetPurgeConfigType = ProductSetPurgeConfig::class;
  protected $productSetPurgeConfigDataType = '';

  
  public function setDeleteOrphanProducts($deleteOrphanProducts)
  {
    $this->deleteOrphanProducts = $deleteOrphanProducts;
  }
  
  public function getDeleteOrphanProducts()
  {
    return $this->deleteOrphanProducts;
  }
  
  public function setForce($force)
  {
    $this->force = $force;
  }
  
  public function getForce()
  {
    return $this->force;
  }
  
  public function setProductSetPurgeConfig(ProductSetPurgeConfig $productSetPurgeConfig)
  {
    $this->productSetPurgeConfig = $productSetPurgeConfig;
  }
  
  public function getProductSetPurgeConfig()
  {
    return $this->productSetPurgeConfig;
  }
}


class_alias(PurgeProductsRequest::class, 'Google_Service_Vision_PurgeProductsRequest');
