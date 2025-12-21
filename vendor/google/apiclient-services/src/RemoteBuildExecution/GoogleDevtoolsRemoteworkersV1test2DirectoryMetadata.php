<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2DirectoryMetadata extends \Google\Model
{
  protected $digestType = GoogleDevtoolsRemoteworkersV1test2Digest::class;
  protected $digestDataType = '';
  public $path;

  
  public function setDigest(GoogleDevtoolsRemoteworkersV1test2Digest $digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
  public function setPath($path)
  {
    $this->path = $path;
  }
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(GoogleDevtoolsRemoteworkersV1test2DirectoryMetadata::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2DirectoryMetadata');
