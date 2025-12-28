<?php


namespace Google\Service\Cloudchannel;

class GoogleCloudChannelV1FetchReportResultsRequest extends \Google\Collection
{
  protected $collection_key = 'partitionKeys';
  
  public $pageSize;
  
  public $pageToken;
  
  public $partitionKeys;

  
  public function setPageSize($pageSize)
  {
    $this->pageSize = $pageSize;
  }
  
  public function getPageSize()
  {
    return $this->pageSize;
  }
  
  public function setPageToken($pageToken)
  {
    $this->pageToken = $pageToken;
  }
  
  public function getPageToken()
  {
    return $this->pageToken;
  }
  
  public function setPartitionKeys($partitionKeys)
  {
    $this->partitionKeys = $partitionKeys;
  }
  
  public function getPartitionKeys()
  {
    return $this->partitionKeys;
  }
}


class_alias(GoogleCloudChannelV1FetchReportResultsRequest::class, 'Google_Service_Cloudchannel_GoogleCloudChannelV1FetchReportResultsRequest');
