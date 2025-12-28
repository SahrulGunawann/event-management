<?php


namespace Google\Service\DisplayVideo;

class BulkListInsertionOrderAssignedTargetingOptionsResponse extends \Google\Collection
{
  protected $collection_key = 'assignedTargetingOptions';
  protected $assignedTargetingOptionsType = AssignedTargetingOption::class;
  protected $assignedTargetingOptionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAssignedTargetingOptions($assignedTargetingOptions)
  {
    $this->assignedTargetingOptions = $assignedTargetingOptions;
  }
  
  public function getAssignedTargetingOptions()
  {
    return $this->assignedTargetingOptions;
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


class_alias(BulkListInsertionOrderAssignedTargetingOptionsResponse::class, 'Google_Service_DisplayVideo_BulkListInsertionOrderAssignedTargetingOptionsResponse');
