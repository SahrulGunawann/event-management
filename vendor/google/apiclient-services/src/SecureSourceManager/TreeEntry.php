<?php


namespace Google\Service\SecureSourceManager;

class TreeEntry extends \Google\Model
{
  
  public const TYPE_OBJECT_TYPE_UNSPECIFIED = 'OBJECT_TYPE_UNSPECIFIED';
  
  public const TYPE_TREE = 'TREE';
  
  public const TYPE_BLOB = 'BLOB';
  
  public const TYPE_COMMIT = 'COMMIT';
  
  public $mode;
  
  public $path;
  
  public $sha;
  
  public $size;
  
  public $type;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setSha($sha)
  {
    $this->sha = $sha;
  }
  
  public function getSha()
  {
    return $this->sha;
  }
  
  public function setSize($size)
  {
    $this->size = $size;
  }
  
  public function getSize()
  {
    return $this->size;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(TreeEntry::class, 'Google_Service_SecureSourceManager_TreeEntry');
