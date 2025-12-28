<?php


namespace Google\Service\ContainerAnalysis;

class ContaineranalysisGoogleDevtoolsCloudbuildV1FileHashes extends \Google\Collection
{
  protected $collection_key = 'fileHash';
  protected $fileHashType = ContaineranalysisGoogleDevtoolsCloudbuildV1Hash::class;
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


class_alias(ContaineranalysisGoogleDevtoolsCloudbuildV1FileHashes::class, 'Google_Service_ContainerAnalysis_ContaineranalysisGoogleDevtoolsCloudbuildV1FileHashes');
