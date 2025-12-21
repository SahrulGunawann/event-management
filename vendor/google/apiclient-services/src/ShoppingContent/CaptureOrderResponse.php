<?php


namespace Google\Service\ShoppingContent;

class CaptureOrderResponse extends \Google\Model
{
  
  public $executionStatus;

  
  public function setExecutionStatus($executionStatus)
  {
    $this->executionStatus = $executionStatus;
  }
  
  public function getExecutionStatus()
  {
    return $this->executionStatus;
  }
}


class_alias(CaptureOrderResponse::class, 'Google_Service_ShoppingContent_CaptureOrderResponse');
