<?php


namespace Google\Service\Slides;

class UpdatePageElementsZOrderRequest extends \Google\Collection
{
  
  public const OPERATION_Z_ORDER_OPERATION_UNSPECIFIED = 'Z_ORDER_OPERATION_UNSPECIFIED';
  
  public const OPERATION_BRING_TO_FRONT = 'BRING_TO_FRONT';
  
  public const OPERATION_BRING_FORWARD = 'BRING_FORWARD';
  
  public const OPERATION_SEND_BACKWARD = 'SEND_BACKWARD';
  
  public const OPERATION_SEND_TO_BACK = 'SEND_TO_BACK';
  protected $collection_key = 'pageElementObjectIds';
  
  public $operation;
  
  public $pageElementObjectIds;

  
  public function setOperation($operation)
  {
    $this->operation = $operation;
  }
  
  public function getOperation()
  {
    return $this->operation;
  }
  
  public function setPageElementObjectIds($pageElementObjectIds)
  {
    $this->pageElementObjectIds = $pageElementObjectIds;
  }
  
  public function getPageElementObjectIds()
  {
    return $this->pageElementObjectIds;
  }
}


class_alias(UpdatePageElementsZOrderRequest::class, 'Google_Service_Slides_UpdatePageElementsZOrderRequest');
