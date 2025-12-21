<?php


namespace Google\Service\YouTubeReporting;

class ListReportTypesResponse extends \Google\Collection
{
  protected $collection_key = 'reportTypes';
  
  public $nextPageToken;
  protected $reportTypesType = ReportType::class;
  protected $reportTypesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReportTypes($reportTypes)
  {
    $this->reportTypes = $reportTypes;
  }
  
  public function getReportTypes()
  {
    return $this->reportTypes;
  }
}


class_alias(ListReportTypesResponse::class, 'Google_Service_YouTubeReporting_ListReportTypesResponse');
