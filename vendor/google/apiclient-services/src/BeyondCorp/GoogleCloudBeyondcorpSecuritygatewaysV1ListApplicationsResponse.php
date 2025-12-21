<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpSecuritygatewaysV1ListApplicationsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $applicationsType = GoogleCloudBeyondcorpSecuritygatewaysV1Application::class;
  protected $applicationsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setApplications($applications)
  {
    $this->applications = $applications;
  }
  
  public function getApplications()
  {
    return $this->applications;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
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


class_alias(GoogleCloudBeyondcorpSecuritygatewaysV1ListApplicationsResponse::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpSecuritygatewaysV1ListApplicationsResponse');
