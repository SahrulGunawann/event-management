<?php


namespace Google\Service\ShoppingContent;

class OrderreturnsAcknowledgeRequest extends \Google\Model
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


class_alias(OrderreturnsAcknowledgeRequest::class, 'Google_Service_ShoppingContent_OrderreturnsAcknowledgeRequest');
