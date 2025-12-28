<?php


namespace Google\Service\Storagetransfer;

class ListTransferJobsResponse extends \Google\Collection
{
  protected $collection_key = 'transferJobs';
  
  public $nextPageToken;
  protected $transferJobsType = TransferJob::class;
  protected $transferJobsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTransferJobs($transferJobs)
  {
    $this->transferJobs = $transferJobs;
  }
  
  public function getTransferJobs()
  {
    return $this->transferJobs;
  }
}


class_alias(ListTransferJobsResponse::class, 'Google_Service_Storagetransfer_ListTransferJobsResponse');
