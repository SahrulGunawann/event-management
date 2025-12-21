<?php


namespace Google\Service\RemoteBuildExecution;

class GoogleDevtoolsRemoteworkersV1test2Blob extends \Google\Model
{
  public $contents;
  protected $digestType = GoogleDevtoolsRemoteworkersV1test2Digest::class;
  protected $digestDataType = '';

  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setDigest(GoogleDevtoolsRemoteworkersV1test2Digest $digest)
  {
    $this->digest = $digest;
  }
  
  public function getDigest()
  {
    return $this->digest;
  }
}


class_alias(GoogleDevtoolsRemoteworkersV1test2Blob::class, 'Google_Service_RemoteBuildExecution_GoogleDevtoolsRemoteworkersV1test2Blob');
