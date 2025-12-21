<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2Directory extends \Google\Collection
{
  protected $collection_key = 'files';
  protected $directoriesType = GoogleDevtoolsRemoteworkersV1test2DirectoryMetadata::class;
  protected $directoriesDataType = 'array';
  protected $filesType = GoogleDevtoolsRemoteworkersV1test2FileMetadata::class;
  protected $filesDataType = 'array';

  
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
}


class_alias(GoogleDevtoolsRemoteworkersV1test2Directory::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2Directory');
