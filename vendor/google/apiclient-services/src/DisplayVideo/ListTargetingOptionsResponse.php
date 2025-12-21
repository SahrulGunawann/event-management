<?php


namespace Google\Service\DisplayVideo;

class ListTargetingOptionsResponse extends \Google\Collection
{
  protected $collection_key = 'targetingOptions';
  
  public $nextPageToken;
  protected $targetingOptionsType = TargetingOption::class;
  protected $targetingOptionsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTargetingOptions($targetingOptions)
  {
    $this->targetingOptions = $targetingOptions;
  }
  
  public function getTargetingOptions()
  {
    return $this->targetingOptions;
  }
}


class_alias(ListTargetingOptionsResponse::class, 'Google_Service_DisplayVideo_ListTargetingOptionsResponse');
