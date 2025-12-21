<?php


namespace Google\Service\TPU;

class ListTensorFlowVersionsResponse extends \Google\Collection
{
  protected $collection_key = 'unreachable';
  
  public $nextPageToken;
  protected $tensorflowVersionsType = TensorFlowVersion::class;
  protected $tensorflowVersionsDataType = 'array';
  
  public $unreachable;

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setTensorflowVersions($tensorflowVersions)
  {
    $this->tensorflowVersions = $tensorflowVersions;
  }
  
  public function getTensorflowVersions()
  {
    return $this->tensorflowVersions;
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


class_alias(ListTensorFlowVersionsResponse::class, 'Google_Service_TPU_ListTensorFlowVersionsResponse');
