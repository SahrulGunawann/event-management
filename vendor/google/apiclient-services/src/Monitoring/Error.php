<?php


namespace Google\Service\Monitoring;

class Error extends \Google\Model
{
  
  public $pointCount;
  protected $statusType = Status::class;
  protected $statusDataType = '';

  
  public function setPointCount($pointCount)
  {
    $this->pointCount = $pointCount;
  }
  
  public function getPointCount()
  {
    return $this->pointCount;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(Error::class, 'Google_Service_Monitoring_Error');
