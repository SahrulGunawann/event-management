<?php


namespace Google\Service\DisplayVideo;

class BulkEditAssignedTargetingOptionsResponse extends \Google\Collection
{
  protected $collection_key = 'updatedLineItemIds';
  protected $errorsType = Status::class;
  protected $errorsDataType = 'array';
  
  public $failedLineItemIds;
  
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
  
  public function setUpdatedLineItemIds($updatedLineItemIds)
  {
    $this->updatedLineItemIds = $updatedLineItemIds;
  }
  
  public function getUpdatedLineItemIds()
  {
    return $this->updatedLineItemIds;
  }
}


class_alias(BulkEditAssignedTargetingOptionsResponse::class, 'Google_Service_DisplayVideo_BulkEditAssignedTargetingOptionsResponse');
