<?php


namespace Google\Service\Logging;

class TailLogEntriesRequest extends \Google\Collection
{
  protected $collection_key = 'resourceNames';
  
  public $bufferWindow;
  
  public $filter;
  
  public $resourceNames;

  
  public function setBufferWindow($bufferWindow)
  {
    $this->bufferWindow = $bufferWindow;
  }
  
  public function getBufferWindow()
  {
    return $this->bufferWindow;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setResourceNames($resourceNames)
  {
    $this->resourceNames = $resourceNames;
  }
  
  public function getResourceNames()
  {
    return $this->resourceNames;
  }
}


class_alias(TailLogEntriesRequest::class, 'Google_Service_Logging_TailLogEntriesRequest');
