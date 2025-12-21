<?php


namespace Google\Service\CloudControlsPartnerService;

class ListAccessApprovalRequestsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $accessApprovalRequestsType = AccessApprovalRequest::class;
  protected $accessApprovalRequestsDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAccessApprovalRequests($accessApprovalRequests)
  {
    $this->accessApprovalRequests = $accessApprovalRequests;
  }
  
  public function getAccessApprovalRequests()
  {
    return $this->accessApprovalRequests;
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


class_alias(ListAccessApprovalRequestsResponse::class, 'Google_Service_CloudControlsPartnerService_ListAccessApprovalRequestsResponse');
