<?php


namespace Google\Service\Vision;

class RemoveProductFromProductSetRequest extends \Google\Model
{
  
  public $product;

  
  public function setProduct($product)
  {
    $this->product = $product;
  }
  
  public function getProduct()
  {
    return $this->product;
  }
}


class_alias(RemoveProductFromProductSetRequest::class, 'Google_Service_Vision_RemoveProductFromProductSetRequest');
