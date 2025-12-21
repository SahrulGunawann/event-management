<?php


namespace Google\Service\Chromewebstore;

class DiffChecksumsResponse extends \Google\Model
{
  protected $checksumsLocationType = CompositeMedia::class;
  protected $checksumsLocationDataType = '';
  
  public $chunkSizeBytes;
  protected $objectLocationType = CompositeMedia::class;
  protected $objectLocationDataType = '';
  
  public $objectSizeBytes;
  
  public $objectVersion;

  
  public function setChecksumsLocation(CompositeMedia $checksumsLocation)
  {
    $this->checksumsLocation = $checksumsLocation;
  }
  
  public function getChecksumsLocation()
  {
    return $this->checksumsLocation;
  }
  
  public function setChunkSizeBytes($chunkSizeBytes)
  {
    $this->chunkSizeBytes = $chunkSizeBytes;
  }
  
  public function getChunkSizeBytes()
  {
    return $this->chunkSizeBytes;
  }
  
  public function setObjectLocation(CompositeMedia $objectLocation)
  {
    $this->objectLocation = $objectLocation;
  }
  
  public function getObjectLocation()
  {
    return $this->objectLocation;
  }
  
  public function setObjectSizeBytes($objectSizeBytes)
  {
    $this->objectSizeBytes = $objectSizeBytes;
  }
  
  public function getObjectSizeBytes()
  {
    return $this->objectSizeBytes;
  }
  
  public function setObjectVersion($objectVersion)
  {
    $this->objectVersion = $objectVersion;
  }
  
  public function getObjectVersion()
  {
    return $this->objectVersion;
  }
}


class_alias(DiffChecksumsResponse::class, 'Google_Service_Chromewebstore_DiffChecksumsResponse');
