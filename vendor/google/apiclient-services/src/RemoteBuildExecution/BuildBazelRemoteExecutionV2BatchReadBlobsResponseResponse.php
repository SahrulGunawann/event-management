<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2BatchReadBlobsResponseResponse extends \Google\Model
{
  public $data;
  protected $digestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $digestDataType = '';
  protected $statusType = GoogleRpcStatus::class;
  protected $statusDataType = '';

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
  
  public function setStatus(GoogleRpcStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(BuildBazelRemoteExecutionV2BatchReadBlobsResponseResponse::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2BatchReadBlobsResponseResponse');
