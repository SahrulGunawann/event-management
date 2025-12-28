<?php


namespace Google\Service\Vision;

class ProductSetPurgeConfig extends \Google\Model
{
  
  public $productSetId;

  
  public function setProductSetId($productSetId)
  {
    $this->productSetId = $productSetId;
  }
  
  public function getProductSetId()
  {
    return $this->productSetId;
  }
}


class_alias(ProductSetPurgeConfig::class, 'Google_Service_Vision_ProductSetPurgeConfig');
