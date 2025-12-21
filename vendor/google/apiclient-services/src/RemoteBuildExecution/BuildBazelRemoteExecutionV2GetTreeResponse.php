<?php


namespace Google\Service\RemoteBuildExecution;

class BuildBazelRemoteExecutionV2GetTreeResponse extends \Google\Collection
{
  protected $collection_key = 'directories';
  protected $directoriesType = BuildBazelRemoteExecutionV2Directory::class;
  protected $directoriesDataType = 'array';
  public $nextPageToken;

  
  public function setDirectories($directories)
  {
    $this->directories = $directories;
  }
  
  public function getDirectories()
  {
    return $this->directories;
  }
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(BuildBazelRemoteExecutionV2GetTreeResponse::class, 'Google_Service_RemoteBuildExecution_BuildBazelRemoteExecutionV2GetTreeResponse');
