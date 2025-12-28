<?php


namespace Google\Service\NetworkManagement;

class QueryOrgVpcFlowLogsConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'vpcFlowLogsConfigs';
  
  public $nextPageToken;
  
  public $unreachable;
  protected $vpcFlowLogsConfigsType = VpcFlowLogsConfig::class;
  protected $vpcFlowLogsConfigsDataType = 'array';

  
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
  
  public function setVpcFlowLogsConfigs($vpcFlowLogsConfigs)
  {
    $this->vpcFlowLogsConfigs = $vpcFlowLogsConfigs;
  }
  
  public function getVpcFlowLogsConfigs()
  {
    return $this->vpcFlowLogsConfigs;
  }
}


class_alias(QueryOrgVpcFlowLogsConfigsResponse::class, 'Google_Service_NetworkManagement_QueryOrgVpcFlowLogsConfigsResponse');
