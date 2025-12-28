<?php


namespace Google\Service\CloudBuild;

class BatchCreateGitLabConnectedRepositoriesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = CreateGitLabConnectedRepositoryRequest::class;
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


class_alias(BatchCreateGitLabConnectedRepositoriesRequest::class, 'Google_Service_CloudBuild_BatchCreateGitLabConnectedRepositoriesRequest');
