<?php


namespace Google\Service\ChromeManagement;

class GoogleChromeManagementV1EnumeratePrintJobsResponse extends \Google\Collection
{
  protected $collection_key = 'printJobs';
  
  public $nextPageToken;
  protected $printJobsType = GoogleChromeManagementV1PrintJob::class;
  protected $printJobsDataType = 'array';
  
  public $totalSize;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setPrintJobs($printJobs)
  {
    $this->printJobs = $printJobs;
  }
  
  public function getPrintJobs()
  {
    return $this->printJobs;
  }
  
  public function setTotalSize($totalSize)
  {
    $this->totalSize = $totalSize;
  }
  
  public function getTotalSize()
  {
    return $this->totalSize;
  }
}


class_alias(GoogleChromeManagementV1EnumeratePrintJobsResponse::class, 'Google_Service_ChromeManagement_GoogleChromeManagementV1EnumeratePrintJobsResponse');
