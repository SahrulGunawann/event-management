<?php


namespace Google\Service\CloudRun;

class GoogleDevtoolsCloudbuildV1FileHashes extends \Google\Collection
{
  protected $collection_key = 'fileHash';
  protected $fileHashType = GoogleDevtoolsCloudbuildV1Hash::class;
  protected $fileHashDataType = 'array';

  
  public function setFileHash($fileHash)
  {
    $this->fileHash = $fileHash;
  }
  
  public function getFileHash()
  {
    return $this->fileHash;
  }
}


class_alias(GoogleDevtoolsCloudbuildV1FileHashes::class, 'Google_Service_CloudRun_GoogleDevtoolsCloudbuildV1FileHashes');
