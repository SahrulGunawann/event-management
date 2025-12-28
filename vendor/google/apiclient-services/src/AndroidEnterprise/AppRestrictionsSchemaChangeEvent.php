<?php


namespace Google\Service\AndroidEnterprise;

class AppRestrictionsSchemaChangeEvent extends \Google\Model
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


class_alias(AppRestrictionsSchemaChangeEvent::class, 'Google_Service_AndroidEnterprise_AppRestrictionsSchemaChangeEvent');
