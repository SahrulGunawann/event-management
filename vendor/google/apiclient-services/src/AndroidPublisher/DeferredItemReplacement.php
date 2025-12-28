<?php


namespace Google\Service\AndroidPublisher;

class DeferredItemReplacement extends \Google\Model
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


class_alias(DeferredItemReplacement::class, 'Google_Service_AndroidPublisher_DeferredItemReplacement');
