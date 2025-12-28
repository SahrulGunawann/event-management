<?php


namespace Google\Service\MyBusinessBusinessCalls;

class ListBusinessCallsInsightsResponse extends \Google\Collection
{
  protected $collection_key = 'businessCallsInsights';
  protected $businessCallsInsightsType = BusinessCallsInsights::class;
  protected $businessCallsInsightsDataType = 'array';
  
  public $nextPageToken;

  
  public function setBusinessCallsInsights($businessCallsInsights)
  {
    $this->businessCallsInsights = $businessCallsInsights;
  }
  
  public function getBusinessCallsInsights()
  {
    return $this->businessCallsInsights;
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


class_alias(ListBusinessCallsInsightsResponse::class, 'Google_Service_MyBusinessBusinessCalls_ListBusinessCallsInsightsResponse');
