<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2Directory extends \Google\Collection
{
  protected $collection_key = 'symlinks';
  protected $directoriesType = BuildBazelRemoteExecutionV2DirectoryNode::class;
  protected $directoriesDataType = 'array';
  protected $filesType = BuildBazelRemoteExecutionV2FileNode::class;
  protected $filesDataType = 'array';
  protected $nodePropertiesType = BuildBazelRemoteExecutionV2NodeProperties::class;
  protected $nodePropertiesDataType = '';
  protected $symlinksType = BuildBazelRemoteExecutionV2SymlinkNode::class;
  protected $symlinksDataType = 'array';

  
  public function setDirectories($directories)
  {
    $this->directories = $directories;
  }
  
  public function getDirectories()
  {
    return $this->directories;
  }
  
  public function setFiles($files)
  {
    $this->files = $files;
  }
  
  public function getFiles()
  {
    return $this->files;
  }
  
  public function setNodeProperties(BuildBazelRemoteExecutionV2NodeProperties $nodeProperties)
  {
    $this->nodeProperties = $nodeProperties;
  }
  
  public function getNodeProperties()
  {
    return $this->nodeProperties;
  }
  
  public function setSymlinks($symlinks)
  {
    $this->symlinks = $symlinks;
  }
  
  public function getSymlinks()
  {
    return $this->symlinks;
  }
}


class_alias(BuildBazelRemoteExecutionV2Directory::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2Directory');
