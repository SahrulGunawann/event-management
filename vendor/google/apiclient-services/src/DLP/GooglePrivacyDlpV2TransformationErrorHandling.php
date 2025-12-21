<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TransformationErrorHandling extends \Google\Model
{
  protected $leaveUntransformedType = GooglePrivacyDlpV2LeaveUntransformed::class;
  protected $leaveUntransformedDataType = '';
  protected $throwErrorType = GooglePrivacyDlpV2ThrowError::class;
  protected $throwErrorDataType = '';

  
  public function setLeaveUntransformed(GooglePrivacyDlpV2LeaveUntransformed $leaveUntransformed)
  {
    $this->leaveUntransformed = $leaveUntransformed;
  }
  
  public function getLeaveUntransformed()
  {
    return $this->leaveUntransformed;
  }
  
  public function setThrowError(GooglePrivacyDlpV2ThrowError $throwError)
  {
    $this->throwError = $throwError;
  }
  
  public function getThrowError()
  {
    return $this->throwError;
  }
}


class_alias(GooglePrivacyDlpV2TransformationErrorHandling::class, 'Google_Service_DLP_GooglePrivacyDlpV2TransformationErrorHandling');
