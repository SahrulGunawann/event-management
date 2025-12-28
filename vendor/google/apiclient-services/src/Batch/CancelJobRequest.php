<?php


namespace Google\Service\Batch;

class CancelJobRequest extends \Google\Model
{
  
  public $requestId;

  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
}


class_alias(CancelJobRequest::class, 'Google_Service_Batch_CancelJobRequest');
