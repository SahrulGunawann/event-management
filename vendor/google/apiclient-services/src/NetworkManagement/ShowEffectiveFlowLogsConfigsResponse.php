<?php


namespace Google\Service\NetworkManagement;

class ShowEffectiveFlowLogsConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $effectiveFlowLogsConfigsType = EffectiveVpcFlowLogsConfig::class;
  protected $effectiveFlowLogsConfigsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setEffectiveFlowLogsConfigs($effectiveFlowLogsConfigs)
  {
    $this->effectiveFlowLogsConfigs = $effectiveFlowLogsConfigs;
  }
  
  public function getEffectiveFlowLogsConfigs()
  {
    return $this->effectiveFlowLogsConfigs;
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


class_alias(ShowEffectiveFlowLogsConfigsResponse::class, 'Google_Service_NetworkManagement_ShowEffectiveFlowLogsConfigsResponse');
