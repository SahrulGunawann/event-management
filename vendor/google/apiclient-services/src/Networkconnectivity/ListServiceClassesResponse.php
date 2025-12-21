<?php


namespace Google\Service\Networkconnectivity;

class ListServiceClassesResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $serviceClassesType = ServiceClass::class;
  protected $serviceClassesDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setServiceClasses($serviceClasses)
  {
    $this->serviceClasses = $serviceClasses;
  }
  
  public function getServiceClasses()
  {
    return $this->serviceClasses;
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


class_alias(ListServiceClassesResponse::class, 'Google_Service_Networkconnectivity_ListServiceClassesResponse');
