<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2DirectoryNode extends \Google\Model
{
  protected $digestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $digestDataType = '';
  public $name;

  
  public function setDigest(BuildBazelRemoteExecutionV2Digest $digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  public function setName($name)
  {
    $this->name = $name;
  }
  public function getName()
  {
    return $this->name;
  }
}


class_alias(BuildBazelRemoteExecutionV2DirectoryNode::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2DirectoryNode');
