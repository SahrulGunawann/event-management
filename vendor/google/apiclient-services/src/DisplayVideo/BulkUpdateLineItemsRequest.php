<?php


namespace Google\Service\DisplayVideo;

class BulkUpdateLineItemsRequest extends \Google\Collection
{
  protected $collection_key = 'lineItemIds';
  
  public $lineItemIds;
  protected $targetLineItemType = LineItem::class;
  protected $targetLineItemDataType = '';
  
  public $updateMask;

  
  public function setLineItemIds($lineItemIds)
  {
    $this->lineItemIds = $lineItemIds;
  }
  
  public function getLineItemIds()
  {
    return $this->lineItemIds;
  }
  
  public function setTargetLineItem(LineItem $targetLineItem)
  {
    $this->targetLineItem = $targetLineItem;
  }
  
  public function getTargetLineItem()
  {
    return $this->targetLineItem;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(BulkUpdateLineItemsRequest::class, 'Google_Service_DisplayVideo_BulkUpdateLineItemsRequest');
