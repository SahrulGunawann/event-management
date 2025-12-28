<?php


namespace Google\Service\ChecksService;

class WaitOperationRequest extends \Google\Model
{
  
  public $timeout;

  
  public function setTimeout($timeout)
  {
    $this->timeout = $timeout;
  }
  
  public function getTimeout()
  {
    return $this->timeout;
  }
}


class_alias(WaitOperationRequest::class, 'Google_Service_ChecksService_WaitOperationRequest');
