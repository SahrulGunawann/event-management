<?php


namespace Google\Service\AndroidEnterprise;

class AppUpdateEvent extends \Google\Model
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


class_alias(AppUpdateEvent::class, 'Google_Service_AndroidEnterprise_AppUpdateEvent');
