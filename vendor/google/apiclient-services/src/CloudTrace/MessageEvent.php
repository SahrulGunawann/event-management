<?php


namespace Google\Service\CloudTrace;

class MessageEvent extends \Google\Model
{
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_SENT = 'SENT';
  
  public const TYPE_RECEIVED = 'RECEIVED';
  
  public $compressedSizeBytes;
  
  public $id;
  
  public $type;
  
  public $uncompressedSizeBytes;

  
  public function setCompressedSizeBytes($compressedSizeBytes)
  {
    $this->compressedSizeBytes = $compressedSizeBytes;
  }
  
  public function getCompressedSizeBytes()
  {
    return $this->compressedSizeBytes;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUncompressedSizeBytes($uncompressedSizeBytes)
  {
    $this->uncompressedSizeBytes = $uncompressedSizeBytes;
  }
  
  public function getUncompressedSizeBytes()
  {
    return $this->uncompressedSizeBytes;
  }
}


class_alias(MessageEvent::class, 'Google_Service_CloudTrace_MessageEvent');
