<?php


namespace Google\Service\Logging;

class LinkMetadata extends \Google\Model
{
  
  public const STATE_OPERATION_STATE_UNSPECIFIED = 'OPERATION_STATE_UNSPECIFIED';
  
  public const STATE_OPERATION_STATE_SCHEDULED = 'OPERATION_STATE_SCHEDULED';
  
  public const STATE_OPERATION_STATE_WAITING_FOR_PERMISSIONS = 'OPERATION_STATE_WAITING_FOR_PERMISSIONS';
  
  public const STATE_OPERATION_STATE_RUNNING = 'OPERATION_STATE_RUNNING';
  
  public const STATE_OPERATION_STATE_SUCCEEDED = 'OPERATION_STATE_SUCCEEDED';
  
  public const STATE_OPERATION_STATE_FAILED = 'OPERATION_STATE_FAILED';
  
  public const STATE_OPERATION_STATE_CANCELLED = 'OPERATION_STATE_CANCELLED';
  
  public const STATE_OPERATION_STATE_PENDING = 'OPERATION_STATE_PENDING';
  protected $createLinkRequestType = CreateLinkRequest::class;
  protected $createLinkRequestDataType = '';
  protected $deleteLinkRequestType = DeleteLinkRequest::class;
  protected $deleteLinkRequestDataType = '';
  
  public $endTime;
  
  public $startTime;
  
  public $state;

  
  public function setCreateLinkRequest(CreateLinkRequest $createLinkRequest)
  {
    $this->createLinkRequest = $createLinkRequest;
  }
  
  public function getCreateLinkRequest()
  {
    return $this->createLinkRequest;
  }
  
  public function setDeleteLinkRequest(DeleteLinkRequest $deleteLinkRequest)
  {
    $this->deleteLinkRequest = $deleteLinkRequest;
  }
  
  public function getDeleteLinkRequest()
  {
    return $this->deleteLinkRequest;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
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


class_alias(LinkMetadata::class, 'Google_Service_Logging_LinkMetadata');
