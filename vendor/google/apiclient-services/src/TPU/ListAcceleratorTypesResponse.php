<?php


namespace Google\Service\TPU;

class ListAcceleratorTypesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  protected $acceleratorTypesType = AcceleratorType::class;
  protected $acceleratorTypesDataType = 'array';
  
  public $nextPageToken;
  
  public $unreachable;

  
  public function setAcceleratorTypes($acceleratorTypes)
  {
    $this->acceleratorTypes = $acceleratorTypes;
  }
  
  public function getAcceleratorTypes()
  {
    return $this->acceleratorTypes;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setUnreachable($unreachable)
  {
    $this->unreachable = $unreachable;
  }
  
  public function getUnreachable()
  {
    return $this->unreachable;
  }
}


class_alias(ListAcceleratorTypesResponse::class, 'Google_Service_TPU_ListAcceleratorTypesResponse');
