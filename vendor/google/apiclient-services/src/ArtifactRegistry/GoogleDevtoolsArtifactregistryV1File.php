<?php


namespace Google\Service\ArtifactRegistry;

class GoogleDevtoolsArtifactregistryV1File extends \Google\Collection
{
  protected $collection_key = 'hashes';
  
  public $annotations;
  
  public $createTime;
  
  public $fetchTime;
  protected $hashesType = Hash::class;
  protected $hashesDataType = 'array';
  
  public $name;
  
  public $owner;
  
  public $sizeBytes;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setFetchTime($fetchTime)
  {
    $this->fetchTime = $fetchTime;
  }
  
  public function getFetchTime()
  {
    return $this->fetchTime;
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
  
  public function setOwner($owner)
  {
    $this->owner = $owner;
  }
  
  public function getOwner()
  {
    return $this->owner;
  }
  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleDevtoolsArtifactregistryV1File::class, 'Google_Service_ArtifactRegistry_GoogleDevtoolsArtifactregistryV1File');
