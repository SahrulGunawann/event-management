<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2BatchUpdateBlobsResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = BuildBazelRemoteExecutionV2BatchUpdateBlobsResponseResponse::class;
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


class_alias(BuildBazelRemoteExecutionV2BatchUpdateBlobsResponse::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2BatchUpdateBlobsResponse');
