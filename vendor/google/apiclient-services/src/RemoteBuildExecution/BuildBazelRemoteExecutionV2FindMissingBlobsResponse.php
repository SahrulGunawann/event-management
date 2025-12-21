<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2FindMissingBlobsResponse extends \Google\Collection
{
  protected $collection_key = 'missingBlobDigests';
  protected $missingBlobDigestsType = BuildBazelRemoteExecutionV2Digest::class;
  protected $missingBlobDigestsDataType = 'array';

  
  public function setMissingBlobDigests($missingBlobDigests)
  {
    $this->missingBlobDigests = $missingBlobDigests;
  }
  
  public function getMissingBlobDigests()
  {
    return $this->missingBlobDigests;
  }
}


class_alias(BuildBazelRemoteExecutionV2FindMissingBlobsResponse::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2FindMissingBlobsResponse');
