<?php


namespace Google\Service\ContainerAnalysis;

class FileHashes extends \Google\Collection
{
  protected $collection_key = 'fileHash';
  protected $fileHashType = Hash::class;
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


class_alias(FileHashes::class, 'Google_Service_ContainerAnalysis_FileHashes');
