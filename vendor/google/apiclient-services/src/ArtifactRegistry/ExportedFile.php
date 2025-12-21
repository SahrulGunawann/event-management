<?php


namespace Google\Service\ArtifactRegistry;

class ExportedFile extends \Google\Collection
{
  protected $collection_key = 'hashes';
  
  public $gcsObjectPath;
  protected $hashesType = Hash::class;
  protected $hashesDataType = 'array';
  
  public $name;

  
  public function setGcsObjectPath($gcsObjectPath)
  {
    $this->gcsObjectPath = $gcsObjectPath;
  }
  
  public function getGcsObjectPath()
  {
    return $this->gcsObjectPath;
  }
  
  public function setHashes($hashes)
  {
    $this->hashes = $hashes;
  }
  
  public function getHashes()
  {
    return $this->hashes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(ExportedFile::class, 'Google_Service_ArtifactRegistry_ExportedFile');
