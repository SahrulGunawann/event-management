<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaListReportsResponse extends \Google\Collection
{
  protected $collection_key = 'reports';
  
  public $nextPageToken;
  protected $reportsType = GoogleChecksReportV1alphaReport::class;
  protected $reportsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setReports($reports)
  {
    $this->reports = $reports;
  }
  
  public function getReports()
  {
    return $this->reports;
  }
}


class_alias(GoogleChecksReportV1alphaListReportsResponse::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaListReportsResponse');
