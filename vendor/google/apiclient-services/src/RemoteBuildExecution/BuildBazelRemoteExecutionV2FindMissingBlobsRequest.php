<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2FindMissingBlobsRequest extends \Google\Collection
{
  protected $collection_key = 'blobDigests';
  protected $blobDigestsType = BuildBazelRemoteExecutionV2Digest::class;
  protected $blobDigestsDataType = 'array';

  
  public function setBlobDigests($blobDigests)
  {
    $this->blobDigests = $blobDigests;
  }
  
  public function getBlobDigests()
  {
    return $this->blobDigests;
  }
}


class_alias(BuildBazelRemoteExecutionV2FindMissingBlobsRequest::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2FindMissingBlobsRequest');
