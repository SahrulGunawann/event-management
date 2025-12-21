<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1SearchErrorReportsResponse extends \Google\Collection
{
  protected $collection_key = 'errorReports';
  protected $errorReportsType = GooglePlayDeveloperReportingV1beta1ErrorReport::class;
  protected $errorReportsDataType = 'array';
  
  public $nextPageToken;

  
  public function setErrorReports($errorReports)
  {
    $this->errorReports = $errorReports;
  }
  
  public function getErrorReports()
  {
    return $this->errorReports;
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


class_alias(GooglePlayDeveloperReportingV1beta1SearchErrorReportsResponse::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1SearchErrorReportsResponse');
