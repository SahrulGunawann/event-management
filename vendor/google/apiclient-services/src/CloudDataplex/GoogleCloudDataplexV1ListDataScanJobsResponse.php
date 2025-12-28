<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListDataScanJobsResponse extends \Google\Collection
{
  protected $collection_key = 'dataScanJobs';
  protected $dataScanJobsType = GoogleCloudDataplexV1DataScanJob::class;
  protected $dataScanJobsDataType = 'array';
  
  public $nextPageToken;

  
  public function setDataScanJobs($dataScanJobs)
  {
    $this->dataScanJobs = $dataScanJobs;
  }
  
  public function getDataScanJobs()
  {
    return $this->dataScanJobs;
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


class_alias(GoogleCloudDataplexV1ListDataScanJobsResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListDataScanJobsResponse');
