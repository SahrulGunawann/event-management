<?php


namespace Google\Service\DisplayVideo;

class BulkListAssignedTargetingOptionsResponse extends \Google\Collection
{
  protected $collection_key = 'lineItemAssignedTargetingOptions';
  protected $lineItemAssignedTargetingOptionsType = LineItemAssignedTargetingOption::class;
  protected $lineItemAssignedTargetingOptionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setLineItemAssignedTargetingOptions($lineItemAssignedTargetingOptions)
  {
    $this->lineItemAssignedTargetingOptions = $lineItemAssignedTargetingOptions;
  }
  
  public function getLineItemAssignedTargetingOptions()
  {
    return $this->lineItemAssignedTargetingOptions;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(BulkListAssignedTargetingOptionsResponse::class, 'Google_Service_DisplayVideo_BulkListAssignedTargetingOptionsResponse');
