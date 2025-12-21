<?php


namespace Google\Service\DisplayVideo;

class BulkListAdGroupAssignedTargetingOptionsResponse extends \Google\Collection
{
  protected $collection_key = 'adGroupAssignedTargetingOptions';
  protected $adGroupAssignedTargetingOptionsType = AdGroupAssignedTargetingOption::class;
  protected $adGroupAssignedTargetingOptionsDataType = 'array';
  
  public $nextPageToken;

  
  public function setAdGroupAssignedTargetingOptions($adGroupAssignedTargetingOptions)
  {
    $this->adGroupAssignedTargetingOptions = $adGroupAssignedTargetingOptions;
  }
  
  public function getAdGroupAssignedTargetingOptions()
  {
    return $this->adGroupAssignedTargetingOptions;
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


class_alias(BulkListAdGroupAssignedTargetingOptionsResponse::class, 'Google_Service_DisplayVideo_BulkListAdGroupAssignedTargetingOptionsResponse');
