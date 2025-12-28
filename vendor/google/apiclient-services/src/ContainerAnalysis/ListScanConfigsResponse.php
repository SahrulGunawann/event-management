<?php


namespace Google\Service\ContainerAnalysis;

class ListScanConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'scanConfigs';
  public $nextPageToken;
  protected $scanConfigsType = ScanConfig::class;
  protected $scanConfigsDataType = 'array';

  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setScanConfigs($scanConfigs)
  {
    $this->scanConfigs = $scanConfigs;
  }
  
  public function getScanConfigs()
  {
    return $this->scanConfigs;
  }
}


class_alias(ListScanConfigsResponse::class, 'Google_Service_ContainerAnalysis_ListScanConfigsResponse');
