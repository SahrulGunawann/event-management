<?php


namespace Google\Service\Playdeveloperreporting;

class GooglePlayDeveloperReportingV1beta1SearchErrorIssuesResponse extends \Google\Collection
{
  protected $collection_key = 'errorIssues';
  protected $errorIssuesType = GooglePlayDeveloperReportingV1beta1ErrorIssue::class;
  protected $errorIssuesDataType = 'array';
  
  public $nextPageToken;

  
  public function setErrorIssues($errorIssues)
  {
    $this->errorIssues = $errorIssues;
  }
  
  public function getErrorIssues()
  {
    return $this->errorIssues;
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


class_alias(GooglePlayDeveloperReportingV1beta1SearchErrorIssuesResponse::class, 'Google_Service_Playdeveloperreporting_GooglePlayDeveloperReportingV1beta1SearchErrorIssuesResponse');
