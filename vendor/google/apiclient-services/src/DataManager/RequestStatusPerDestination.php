<?php


namespace Google\Service\DataManager;

class RequestStatusPerDestination extends \Google\Model
{
  
  public const REQUEST_STATUS_REQUEST_STATUS_UNKNOWN = 'REQUEST_STATUS_UNKNOWN';
  
  public const REQUEST_STATUS_SUCCESS = 'SUCCESS';
  
  public const REQUEST_STATUS_PROCESSING = 'PROCESSING';
  
  public const REQUEST_STATUS_FAILED = 'FAILED';
  
  public const REQUEST_STATUS_PARTIAL_SUCCESS = 'PARTIAL_SUCCESS';
  protected $audienceMembersIngestionStatusType = IngestAudienceMembersStatus::class;
  protected $audienceMembersIngestionStatusDataType = '';
  protected $audienceMembersRemovalStatusType = RemoveAudienceMembersStatus::class;
  protected $audienceMembersRemovalStatusDataType = '';
  protected $destinationType = Destination::class;
  protected $destinationDataType = '';
  protected $errorInfoType = ErrorInfo::class;
  protected $errorInfoDataType = '';
  protected $eventsIngestionStatusType = IngestEventsStatus::class;
  protected $eventsIngestionStatusDataType = '';
  
  public $requestStatus;
  protected $warningInfoType = WarningInfo::class;
  protected $warningInfoDataType = '';

  
  public function setAudienceMembersIngestionStatus(IngestAudienceMembersStatus $audienceMembersIngestionStatus)
  {
    $this->audienceMembersIngestionStatus = $audienceMembersIngestionStatus;
  }
  
  public function getAudienceMembersIngestionStatus()
  {
    return $this->audienceMembersIngestionStatus;
  }
  
  public function setAudienceMembersRemovalStatus(RemoveAudienceMembersStatus $audienceMembersRemovalStatus)
  {
    $this->audienceMembersRemovalStatus = $audienceMembersRemovalStatus;
  }
  
  public function getAudienceMembersRemovalStatus()
  {
    return $this->audienceMembersRemovalStatus;
  }
  
  public function setDestination(Destination $destination)
  {
    $this->destination = $destination;
  }
  
  public function getDestination()
  {
    return $this->destination;
  }
  
  public function setErrorInfo(ErrorInfo $errorInfo)
  {
    $this->errorInfo = $errorInfo;
  }
  
  public function getErrorInfo()
  {
    return $this->errorInfo;
  }
  
  public function setEventsIngestionStatus(IngestEventsStatus $eventsIngestionStatus)
  {
    $this->eventsIngestionStatus = $eventsIngestionStatus;
  }
  
  public function getEventsIngestionStatus()
  {
    return $this->eventsIngestionStatus;
  }
  
  public function setRequestStatus($requestStatus)
  {
    $this->requestStatus = $requestStatus;
  }
  
  public function getRequestStatus()
  {
    return $this->requestStatus;
  }
  
  public function setWarningInfo(WarningInfo $warningInfo)
  {
    $this->warningInfo = $warningInfo;
  }
  
  public function getWarningInfo()
  {
    return $this->warningInfo;
  }
}


class_alias(RequestStatusPerDestination::class, 'Google_Service_DataManager_RequestStatusPerDestination');
