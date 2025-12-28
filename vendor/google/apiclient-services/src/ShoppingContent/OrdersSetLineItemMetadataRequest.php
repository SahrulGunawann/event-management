<?php


namespace Google\Service\ShoppingContent;

class OrdersSetLineItemMetadataRequest extends \Google\Collection
{
  protected $collection_key = 'annotations';
  protected $annotationsType = OrderMerchantProvidedAnnotation::class;
  protected $annotationsDataType = 'array';
  
  public $lineItemId;
  
  public $operationId;
  
  public $productId;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setLineItemId($lineItemId)
  {
    $this->lineItemId = $lineItemId;
  }
  
  public function getLineItemId()
  {
    return $this->lineItemId;
  }
  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
  
  public function setProductId($productId)
  {
    $this->productId = $productId;
  }
  
  public function getProductId()
  {
    return $this->productId;
  }
}


class_alias(OrdersSetLineItemMetadataRequest::class, 'Google_Service_ShoppingContent_OrdersSetLineItemMetadataRequest');
