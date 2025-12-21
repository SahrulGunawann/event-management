<?php


namespace Google\Service\SecurityCommandCenter;

class GoogleCloudSecuritycenterV2ExternalSystem extends \Google\Collection
{
  protected $collection_key = 'assignees';
  
  public $assignees;
  
  public $caseCloseTime;
  
  public $caseCreateTime;
  
  public $casePriority;
  
  public $caseSla;
  
  public $caseUri;
  
  public $externalSystemUpdateTime;
  
  public $externalUid;
  
  public $name;
  
  public $status;
  protected $ticketInfoType = GoogleCloudSecuritycenterV2TicketInfo::class;
  protected $ticketInfoDataType = '';

  
  public function setAssignees($assignees)
  {
    $this->assignees = $assignees;
  }
  
  public function getAssignees()
  {
    return $this->assignees;
  }
  
  public function setCaseCloseTime($caseCloseTime)
  {
    $this->caseCloseTime = $caseCloseTime;
  }
  
  public function getCaseCloseTime()
  {
    return $this->caseCloseTime;
  }
  
  public function setCaseCreateTime($caseCreateTime)
  {
    $this->caseCreateTime = $caseCreateTime;
  }
  
  public function getCaseCreateTime()
  {
    return $this->caseCreateTime;
  }
  
  public function setCasePriority($casePriority)
  {
    $this->casePriority = $casePriority;
  }
  
  public function getCasePriority()
  {
    return $this->casePriority;
  }
  
  public function setCaseSla($caseSla)
  {
    $this->caseSla = $caseSla;
  }
  
  public function getCaseSla()
  {
    return $this->caseSla;
  }
  
  public function setCaseUri($caseUri)
  {
    $this->caseUri = $caseUri;
  }
  
  public function getCaseUri()
  {
    return $this->caseUri;
  }
  
  public function setExternalSystemUpdateTime($externalSystemUpdateTime)
  {
    $this->externalSystemUpdateTime = $externalSystemUpdateTime;
  }
  
  public function getExternalSystemUpdateTime()
  {
    return $this->externalSystemUpdateTime;
  }
  
  public function setExternalUid($externalUid)
  {
    $this->externalUid = $externalUid;
  }
  
  public function getExternalUid()
  {
    return $this->externalUid;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTicketInfo(GoogleCloudSecuritycenterV2TicketInfo $ticketInfo)
  {
    $this->ticketInfo = $ticketInfo;
  }
  
  public function getTicketInfo()
  {
    return $this->ticketInfo;
  }
}


class_alias(GoogleCloudSecuritycenterV2ExternalSystem::class, 'Google_Service_SecurityCommandCenter_GoogleCloudSecuritycenterV2ExternalSystem');
