<?php


namespace Google\Service\CloudBuild;

class BatchCreateBitbucketServerConnectedRepositoriesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = CreateBitbucketServerConnectedRepositoryRequest::class;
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


class_alias(BatchCreateBitbucketServerConnectedRepositoriesRequest::class, 'Google_Service_CloudBuild_BatchCreateBitbucketServerConnectedRepositoriesRequest');
