<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2BatchUpdateBlobsRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = BuildBazelRemoteExecutionV2BatchUpdateBlobsRequestRequest::class;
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


class_alias(BuildBazelRemoteExecutionV2BatchUpdateBlobsRequest::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2BatchUpdateBlobsRequest');
