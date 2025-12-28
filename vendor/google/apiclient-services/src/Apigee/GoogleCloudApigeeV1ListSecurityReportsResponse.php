<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListSecurityReportsResponse extends \Google\Collection
{
  protected $collection_key = 'securityReports';
  
  public $nextPageToken;
  protected $securityReportsType = GoogleCloudApigeeV1SecurityReport::class;
  protected $securityReportsDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setSecurityReports($securityReports)
  {
    $this->securityReports = $securityReports;
  }
  
  public function getSecurityReports()
  {
    return $this->securityReports;
  }
}


class_alias(GoogleCloudApigeeV1ListSecurityReportsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListSecurityReportsResponse');
