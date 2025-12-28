<?php


namespace Google\Service\Datastore;

class Key extends \Google\Collection
{
  protected $collection_key = 'path';
  protected $partitionIdType = PartitionId::class;
  protected $partitionIdDataType = '';
  protected $pathType = PathElement::class;
  protected $pathDataType = 'array';

  
  public function setPartitionId(PartitionId $partitionId)
  {
    $this->partitionId = $partitionId;
  }
  
  public function getPartitionId()
  {
    return $this->partitionId;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
}


class_alias(Key::class, 'Google_Service_Datastore_Key');
