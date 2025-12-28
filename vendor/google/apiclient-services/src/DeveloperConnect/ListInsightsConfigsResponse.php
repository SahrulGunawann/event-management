<?php


namespace Google\Service\DeveloperConnect;

class ListInsightsConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $insightsConfigsType = InsightsConfig::class;
  protected $insightsConfigsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setInsightsConfigs($insightsConfigs)
  {
    $this->insightsConfigs = $insightsConfigs;
  }
  
  public function getInsightsConfigs()
  {
    return $this->insightsConfigs;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListInsightsConfigsResponse::class, 'Google_Service_DeveloperConnect_ListInsightsConfigsResponse');
