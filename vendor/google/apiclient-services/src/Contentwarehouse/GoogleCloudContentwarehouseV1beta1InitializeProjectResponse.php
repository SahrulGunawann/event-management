<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1beta1InitializeProjectResponse extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public $message;
  
  public $state;

  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudContentwarehouseV1beta1InitializeProjectResponse::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1beta1InitializeProjectResponse');
