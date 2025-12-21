<?php


namespace Google\Service\Storage;

class RewriteResponse extends \Google\Model
{
  
  public $done;
  
  public $kind;
  
  public $objectSize;
  protected $resourceType = StorageObject::class;
  protected $resourceDataType = '';
  
  public $rewriteToken;
  
  public $totalBytesRewritten;

  
  public function setDone($done)
  {
    $this->done = $done;
  }
  
  public function getDone()
  {
    return $this->done;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setObjectSize($objectSize)
  {
    $this->objectSize = $objectSize;
  }
  
  public function getObjectSize()
  {
    return $this->objectSize;
  }
  
  public function setResource(StorageObject $resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setRewriteToken($rewriteToken)
  {
    $this->rewriteToken = $rewriteToken;
  }
  
  public function getRewriteToken()
  {
    return $this->rewriteToken;
  }
  
  public function setTotalBytesRewritten($totalBytesRewritten)
  {
    $this->totalBytesRewritten = $totalBytesRewritten;
  }
  
  public function getTotalBytesRewritten()
  {
    return $this->totalBytesRewritten;
  }
}


class_alias(RewriteResponse::class, 'Google_Service_Storage_RewriteResponse');
