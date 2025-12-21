<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2Tree extends \Google\Collection
{
  protected $collection_key = 'children';
  protected $childrenType = BuildBazelRemoteExecutionV2Directory::class;
  protected $childrenDataType = 'array';
  protected $rootType = BuildBazelRemoteExecutionV2Directory::class;
  protected $rootDataType = '';

  
  public function setChildren($children)
  {
    $this->children = $children;
  }
  
  public function getChildren()
  {
    return $this->children;
  }
  
  public function setRoot(BuildBazelRemoteExecutionV2Directory $root)
  {
    $this->root = $root;
  }
  
  public function getRoot()
  {
    return $this->root;
  }
}


class_alias(BuildBazelRemoteExecutionV2Tree::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2Tree');
