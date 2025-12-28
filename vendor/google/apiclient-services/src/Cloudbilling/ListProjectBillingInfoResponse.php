<?php


namespace Google\Service\Cloudbilling;

class ListProjectBillingInfoResponse extends \Google\Collection
{
  protected $collection_key = 'projectBillingInfo';
  
  public $nextPageToken;
  protected $projectBillingInfoType = ProjectBillingInfo::class;
  protected $projectBillingInfoDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setProjectBillingInfo($projectBillingInfo)
  {
    $this->projectBillingInfo = $projectBillingInfo;
  }
  
  public function getProjectBillingInfo()
  {
    return $this->projectBillingInfo;
  }
}


class_alias(ListProjectBillingInfoResponse::class, 'Google_Service_Cloudbilling_ListProjectBillingInfoResponse');
