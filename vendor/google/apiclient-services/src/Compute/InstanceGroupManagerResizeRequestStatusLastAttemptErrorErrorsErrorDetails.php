<?php


namespace Google\Service\Compute;

class InstanceGroupManagerResizeRequestStatusLastAttemptErrorErrorsErrorDetails extends \Google\Model
{
  protected $errorInfoType = ErrorInfo::class;
  protected $errorInfoDataType = '';
  protected $helpType = Help::class;
  protected $helpDataType = '';
  protected $localizedMessageType = LocalizedMessage::class;
  protected $localizedMessageDataType = '';
  protected $quotaInfoType = QuotaExceededInfo::class;
  protected $quotaInfoDataType = '';

  
  public function setErrorInfo(ErrorInfo $errorInfo)
  {
    $this->errorInfo = $errorInfo;
  }
  
  public function getErrorInfo()
  {
    return $this->errorInfo;
  }
  
  public function setHelp(Help $help)
  {
    $this->help = $help;
  }
  
  public function getHelp()
  {
    return $this->help;
  }
  
  public function setLocalizedMessage(LocalizedMessage $localizedMessage)
  {
    $this->localizedMessage = $localizedMessage;
  }
  
  public function getLocalizedMessage()
  {
    return $this->localizedMessage;
  }
  
  public function setQuotaInfo(QuotaExceededInfo $quotaInfo)
  {
    $this->quotaInfo = $quotaInfo;
  }
  
  public function getQuotaInfo()
  {
    return $this->quotaInfo;
  }
}


class_alias(InstanceGroupManagerResizeRequestStatusLastAttemptErrorErrorsErrorDetails::class, 'Google_Service_Compute_InstanceGroupManagerResizeRequestStatusLastAttemptErrorErrorsErrorDetails');
