<?php


namespace Google\Service\BigQueryDataTransfer;

class ListTransferConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'transferConfigs';
  
  public $nextPageToken;
  protected $transferConfigsType = TransferConfig::class;
  protected $transferConfigsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTransferConfigs($transferConfigs)
  {
    $this->transferConfigs = $transferConfigs;
  }
  
  public function getTransferConfigs()
  {
    return $this->transferConfigs;
  }
}


class_alias(ListTransferConfigsResponse::class, 'Google_Service_BigQueryDataTransfer_ListTransferConfigsResponse');
