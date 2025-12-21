<?php


namespace Google\Service\Connectors;

class CheckReadinessResponse extends \Google\Model
{
  
  public $status;

  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(CheckReadinessResponse::class, 'Google_Service_Connectors_CheckReadinessResponse');
