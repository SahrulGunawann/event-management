<?php


namespace Google\Service\AndroidManagement;

class EsimCommandStatus extends \Google\Model
{
  
  public const STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const STATUS_SUCCESS = 'SUCCESS';
  
  public const STATUS_IN_PROGRESS = 'IN_PROGRESS';
  
  public const STATUS_PENDING_USER_ACTION = 'PENDING_USER_ACTION';
  
  public const STATUS_ERROR_SETUP_IN_PROGRESS = 'ERROR_SETUP_IN_PROGRESS';
  
  public const STATUS_ERROR_USER_DENIED = 'ERROR_USER_DENIED';
  
  public const STATUS_INTERNAL_ERROR = 'INTERNAL_ERROR';
  
  public const STATUS_ERROR_ICC_ID_NOT_FOUND = 'ERROR_ICC_ID_NOT_FOUND';
  
  public const STATUS_ERROR_MULTIPLE_ACTIVE_ESIMS_NO_AVAILABLE_SLOT = 'ERROR_MULTIPLE_ACTIVE_ESIMS_NO_AVAILABLE_SLOT';
  protected $esimInfoType = EsimInfo::class;
  protected $esimInfoDataType = '';
  protected $internalErrorDetailsType = InternalErrorDetails::class;
  protected $internalErrorDetailsDataType = '';
  
  public $status;

  
  public function setEsimInfo(EsimInfo $esimInfo)
  {
    $this->esimInfo = $esimInfo;
  }
  
  public function getEsimInfo()
  {
    return $this->esimInfo;
  }
  
  public function setInternalErrorDetails(InternalErrorDetails $internalErrorDetails)
  {
    $this->internalErrorDetails = $internalErrorDetails;
  }
  
  public function getInternalErrorDetails()
  {
    return $this->internalErrorDetails;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(EsimCommandStatus::class, 'Google_Service_AndroidManagement_EsimCommandStatus');
