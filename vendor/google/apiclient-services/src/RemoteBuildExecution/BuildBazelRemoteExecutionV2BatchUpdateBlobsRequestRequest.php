<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2BatchUpdateBlobsRequestRequest extends \Google\Model
{
  public $data;
  protected $digestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $digestDataType = '';

  public function setData($data)
  {
    $this->data = $data;
  }
  public function getData()
  {
    return $this->data;
  }
  
  public function setDigest(BuildBazelRemoteExecutionV2Digest $digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
}


class_alias(BuildBazelRemoteExecutionV2BatchUpdateBlobsRequestRequest::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2BatchUpdateBlobsRequestRequest');
