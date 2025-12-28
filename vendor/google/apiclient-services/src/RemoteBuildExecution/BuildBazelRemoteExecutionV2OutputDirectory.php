<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2OutputDirectory extends \Google\Model
{
  public $path;
  protected $treeDigestType = BuildBazelRemoteExecutionV2Digest::class;
  protected $treeDigestDataType = '';

  public function setPath($path)
  {
    $this->path = $path;
  }
  public function getPath()
  {
    return $this->path;
  }
  
  public function setTreeDigest(BuildBazelRemoteExecutionV2Digest $treeDigest)
  {
    $this->treeDigest = $treeDigest;
  }
  
  public function getTreeDigest()
  {
    return $this->treeDigest;
  }
}


class_alias(BuildBazelRemoteExecutionV2OutputDirectory::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2OutputDirectory');
