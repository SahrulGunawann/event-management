<?php


namespace Google\Service\Spanner;

class ChangeQuorumMetadata extends \Google\Model
{
  
  public $endTime;
  protected $requestType = ChangeQuorumRequest::class;
  protected $requestDataType = '';
  
  public $startTime;

  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setRequest(ChangeQuorumRequest $request)
  {
    $this->request = $request;
  }
  
  public function getRequest()
  {
    return $this->request;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
}


class_alias(ChangeQuorumMetadata::class, 'Google_Service_Spanner_ChangeQuorumMetadata');
