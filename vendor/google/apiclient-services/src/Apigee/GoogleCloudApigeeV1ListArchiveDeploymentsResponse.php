<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ListArchiveDeploymentsResponse extends \Google\Collection
{
  protected $collection_key = 'archiveDeployments';
  protected $archiveDeploymentsType = GoogleCloudApigeeV1ArchiveDeployment::class;
  protected $archiveDeploymentsDataType = 'array';
  
  public $nextPageToken;

  
  public function setArchiveDeployments($archiveDeployments)
  {
    $this->archiveDeployments = $archiveDeployments;
  }
  
  public function getArchiveDeployments()
  {
    return $this->archiveDeployments;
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


class_alias(GoogleCloudApigeeV1ListArchiveDeploymentsResponse::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ListArchiveDeploymentsResponse');
