<?php


namespace Google\Service\SecureSourceManager;

class BatchCreatePullRequestCommentsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = CreatePullRequestCommentRequest::class;
  protected $requestsDataType = 'array';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(BatchCreatePullRequestCommentsRequest::class, 'Google_Service_SecureSourceManager_BatchCreatePullRequestCommentsRequest');
