<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2BatchReadBlobsResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = BuildBazelRemoteExecutionV2BatchReadBlobsResponseResponse::class;
  protected $responsesDataType = 'array';

  
  public function setResponses($responses)
  {
    $this->responses = $responses;
  }
  
  public function getResponses()
  {
    return $this->responses;
  }
}


class_alias(BuildBazelRemoteExecutionV2BatchReadBlobsResponse::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2BatchReadBlobsResponse');
