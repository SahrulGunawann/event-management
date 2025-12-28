<?php


namespace Google\Service\AccessApproval;

class ListApprovalRequestsResponse extends \Google\Collection
{
  protected $collection_key = 'approvalRequests';
  protected $approvalRequestsType = ApprovalRequest::class;
  protected $approvalRequestsDataType = 'array';
  
  public $nextPageToken;

  
  public function setApprovalRequests($approvalRequests)
  {
    $this->approvalRequests = $approvalRequests;
  }
  
  public function getApprovalRequests()
  {
    return $this->approvalRequests;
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


class_alias(ListApprovalRequestsResponse::class, 'Google_Service_AccessApproval_ListApprovalRequestsResponse');
