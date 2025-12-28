<?php


namespace Google\Service\ShoppingContent;

class OrdersUpdateMerchantOrderIdRequest extends \Google\Model
{
  
  public $merchantOrderId;
  
  public $operationId;

  
  public function setMerchantOrderId($merchantOrderId)
  {
    $this->merchantOrderId = $merchantOrderId;
  }
  
  public function getMerchantOrderId()
  {
    return $this->merchantOrderId;
  }
  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
}


class_alias(OrdersUpdateMerchantOrderIdRequest::class, 'Google_Service_ShoppingContent_OrdersUpdateMerchantOrderIdRequest');
