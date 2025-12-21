<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2BatchReadBlobsRequest extends \Google\Collection
{
  protected $collection_key = 'digests';
  protected $digestsType = BuildBazelRemoteExecutionV2Digest::class;
  protected $digestsDataType = 'array';

  
  public function setDigests($digests)
  {
    $this->digests = $digests;
  }
  
  public function getDigests()
  {
    return $this->digests;
  }
}


class_alias(BuildBazelRemoteExecutionV2BatchReadBlobsRequest::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2BatchReadBlobsRequest');
