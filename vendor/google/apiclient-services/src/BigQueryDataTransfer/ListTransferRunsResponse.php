<?php


namespace Google\Service\BigQueryDataTransfer;

class ListTransferRunsResponse extends \Google\Collection
{
  protected $collection_key = 'transferRuns';
  
  public $nextPageToken;
  protected $transferRunsType = TransferRun::class;
  protected $transferRunsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTransferRuns($transferRuns)
  {
    $this->transferRuns = $transferRuns;
  }
  
  public function getTransferRuns()
  {
    return $this->transferRuns;
  }
}


class_alias(ListTransferRunsResponse::class, 'Google_Service_BigQueryDataTransfer_ListTransferRunsResponse');
