<?php


namespace Google\Service\CloudBuild;

class BatchCreateRepositoriesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = CreateRepositoryRequest::class;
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


class_alias(BatchCreateRepositoriesRequest::class, 'Google_Service_CloudBuild_BatchCreateRepositoriesRequest');
