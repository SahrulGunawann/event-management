<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2File extends \Google\Collection
{
  protected $collection_key = 'operations';
  
  public $contents;
  protected $diskPathType = GoogleCloudSecuritycenterV2DiskPath::class;
  protected $diskPathDataType = '';
  
  public $hashedSize;
  protected $operationsType = GoogleCloudSecuritycenterV2FileOperation::class;
  protected $operationsDataType = 'array';
  
  public $partiallyHashed;
  
  public $path;
  
  public $sha256;
  
  public $size;

  
  public function setContents($contents)
  {
    $this->contents = $contents;
  }
  
  public function getContents()
  {
    return $this->contents;
  }
  
  public function setDiskPath(GoogleCloudSecuritycenterV2DiskPath $diskPath)
  {
    $this->diskPath = $diskPath;
  }
  
  public function getDiskPath()
  {
    return $this->diskPath;
  }
  
  public function setHashedSize($hashedSize)
  {
    $this->hashedSize = $hashedSize;
  }
  
  public function getHashedSize()
  {
    return $this->hashedSize;
  }
  
  public function setOperations($operations)
  {
    $this->operations = $operations;
  }
  
  public function getOperations()
  {
    return $this->operations;
  }
  
  public function setPartiallyHashed($partiallyHashed)
  {
    $this->partiallyHashed = $partiallyHashed;
  }
  
  public function getPartiallyHashed()
  {
    return $this->partiallyHashed;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setSha256($sha256)
  {
    $this->sha256 = $sha256;
  }
  
  public function getSha256()
  {
    return $this->sha256;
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


class_alias(GoogleCloudSecuritycenterV2File::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2File');
