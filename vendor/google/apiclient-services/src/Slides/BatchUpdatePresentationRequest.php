<?php


namespace Google\Service\Slides;

class BatchUpdatePresentationRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  protected $requestsType = Request::class;
  protected $requestsDataType = 'array';
  protected $writeControlType = WriteControl::class;
  protected $writeControlDataType = '';

  
  public function setRequests($requests)
  {
    $this->requests = $requests;
  }
  
  public function getRequests()
  {
    return $this->requests;
  }
  
  public function setWriteControl(WriteControl $writeControl)
  {
    $this->writeControl = $writeControl;
  }
  
  public function getWriteControl()
  {
    return $this->writeControl;
  }
}


class_alias(BatchUpdatePresentationRequest::class, 'Google_Service_Slides_BatchUpdatePresentationRequest');
