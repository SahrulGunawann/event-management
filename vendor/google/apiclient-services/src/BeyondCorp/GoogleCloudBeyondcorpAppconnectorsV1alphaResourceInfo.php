<?php


namespace Google\Service\BeyondCorp;

class GoogleCloudBeyondcorpAppconnectorsV1alphaResourceInfo extends \Google\Collection
{
  protected $collection_key = 'sub';
  
  public $id;
  
  public $resource;
  
  public $status;
  protected $subType = GoogleCloudBeyondcorpAppconnectorsV1alphaResourceInfo::class;
  protected $subDataType = 'array';
  
  public $time;

  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setResource($resource)
  {
    $this->resource = $resource;
  }
  
  public function getResource()
  {
    return $this->resource;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSub($sub)
  {
    $this->sub = $sub;
  }
  
  public function getSub()
  {
    return $this->sub;
  }
  
  public function setTime($time)
  {
    $this->time = $time;
  }
  
  public function getTime()
  {
    return $this->time;
  }
}


class_alias(GoogleCloudBeyondcorpAppconnectorsV1alphaResourceInfo::class, 'Google_Service_BeyondCorp_GoogleCloudBeyondcorpAppconnectorsV1alphaResourceInfo');
