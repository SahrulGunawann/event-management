<?php


namespace Google\Service\Networkconnectivity;

class ListMulticloudDataTransferConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $multicloudDataTransferConfigsType = MulticloudDataTransferConfig::class;
  protected $multicloudDataTransferConfigsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setMulticloudDataTransferConfigs($multicloudDataTransferConfigs)
  {
    $this->multicloudDataTransferConfigs = $multicloudDataTransferConfigs;
  }
  
  public function getMulticloudDataTransferConfigs()
  {
    return $this->multicloudDataTransferConfigs;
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


class_alias(ListMulticloudDataTransferConfigsResponse::class, 'Google_Service_Networkconnectivity_ListMulticloudDataTransferConfigsResponse');
