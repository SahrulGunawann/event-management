<?php


namespace Google\Service\MigrationCenterAPI;

class ListReportConfigsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $reportConfigsType = ReportConfig::class;
  protected $reportConfigsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReportConfigs($reportConfigs)
  {
    $this->reportConfigs = $reportConfigs;
  }
  
  public function getReportConfigs()
  {
    return $this->reportConfigs;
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


class_alias(ListReportConfigsResponse::class, 'Google_Service_MigrationCenterAPI_ListReportConfigsResponse');
