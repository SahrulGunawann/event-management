<?php


namespace Google\Service\ShoppingContent;

class OrdersAcknowledgeRequest extends \Google\Model
{
  
  public $operationId;

  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
}


class_alias(OrdersAcknowledgeRequest::class, 'Google_Service_ShoppingContent_OrdersAcknowledgeRequest');
