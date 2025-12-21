<?php


namespace Google\Service\Vision;

class AsyncBatchAnnotateFilesRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  
  public $labels;
  
  public $parent;
  protected $requestsType = AsyncAnnotateFileRequest::class;
  protected $requestsDataType = 'array';

  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
}


class_alias(AsyncBatchAnnotateFilesRequest::class, 'Google_Service_Vision_AsyncBatchAnnotateFilesRequest');
