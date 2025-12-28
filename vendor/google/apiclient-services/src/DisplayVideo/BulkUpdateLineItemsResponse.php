<?php


namespace Google\Service\DisplayVideo;

class BulkUpdateLineItemsResponse extends \Google\Collection
{
  protected $collection_key = 'updatedLineItemIds';
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  
  public $failedLineItemIds;
  
  public $skippedLineItemIds;
  
  public $updatedLineItemIds;

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setFailedLineItemIds($failedLineItemIds)
  {
    $this->failedLineItemIds = $failedLineItemIds;
  }
  
  public function getFailedLineItemIds()
  {
    return $this->failedLineItemIds;
  }
  
  public function setSkippedLineItemIds($skippedLineItemIds)
  {
    $this->skippedLineItemIds = $skippedLineItemIds;
  }
  
  public function getSkippedLineItemIds()
  {
    return $this->skippedLineItemIds;
  }
  
  public function setUpdatedLineItemIds($updatedLineItemIds)
  {
    $this->updatedLineItemIds = $updatedLineItemIds;
  }
  
  public function getUpdatedLineItemIds()
  {
    return $this->updatedLineItemIds;
  }
}


class_alias(BulkUpdateLineItemsResponse::class, 'Google_Service_DisplayVideo_BulkUpdateLineItemsResponse');
