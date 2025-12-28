<?php


namespace Google\Service\CloudSearch;

class Reference extends \Google\Model
{
  
  public $blobId;
  
  public $contentType;
  
  public $hash;
  
  public $key;
  
  public $name;
  
  public $size;

  
  public function setBlobId($blobId)
  {
    $this->blobId = $blobId;
  }
  
  public function getBlobId()
  {
    return $this->blobId;
  }
  
  public function setContentType($contentType)
  {
    $this->contentType = $contentType;
  }
  
  public function getContentType()
  {
    return $this->contentType;
  }
  
  public function setHash($hash)
  {
    $this->hash = $hash;
  }
  
  public function getHash()
  {
    return $this->hash;
  }
  
  public function setKey($key)
  {
    $this->key = $key;
  }
  
  public function getKey()
  {
    return $this->key;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
}


class_alias(Reference::class, 'Google_Service_CloudSearch_Reference');
