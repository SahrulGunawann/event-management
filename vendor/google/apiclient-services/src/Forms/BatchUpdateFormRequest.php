<?php


namespace Google\Service\Forms;

class BatchUpdateFormRequest extends \Google\Collection
{
  protected $collection_key = 'requests';
  
  public $includeFormInResponse;
  protected $requestsType = Request::class;
  protected $requestsDataType = 'array';
  protected $writeControlType = WriteControl::class;
  protected $writeControlDataType = '';

  
  public function setIncludeFormInResponse($includeFormInResponse)
  {
    $this->includeFormInResponse = $includeFormInResponse;
  }
  
  public function getIncludeFormInResponse()
  {
    return $this->includeFormInResponse;
  }
  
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


class_alias(BatchUpdateFormRequest::class, 'Google_Service_Forms_BatchUpdateFormRequest');
