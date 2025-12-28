<?php


namespace Google\Service\CloudBuild;

class ArtifactResult extends \Google\Collection
{
  protected $collection_key = 'fileHash';
  protected $fileHashType = FileHashes::class;
  protected $fileHashDataType = 'array';
  
  public $location;

  
  public function setFileHash($fileHash)
  {
    $this->fileHash = $fileHash;
  }
  
  public function getFileHash()
  {
    return $this->fileHash;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
}


class_alias(ArtifactResult::class, 'Google_Service_CloudBuild_ArtifactResult');
