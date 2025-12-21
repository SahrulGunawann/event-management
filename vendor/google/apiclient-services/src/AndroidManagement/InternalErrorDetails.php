<?php


namespace Google\Service\AndroidManagement;

class InternalErrorDetails extends \Google\Model
{
  
  public const ERROR_CODE_DETAIL_ERROR_CODE_DETAIL_UNSPECIFIED = 'ERROR_CODE_DETAIL_UNSPECIFIED';
  
  public const ERROR_CODE_DETAIL_ERROR_TIME_OUT = 'ERROR_TIME_OUT';
  
  public const ERROR_CODE_DETAIL_ERROR_EUICC_MISSING = 'ERROR_EUICC_MISSING';
  
  public const ERROR_CODE_DETAIL_ERROR_UNSUPPORTED_VERSION = 'ERROR_UNSUPPORTED_VERSION';
  
  public const ERROR_CODE_DETAIL_ERROR_ADDRESS_MISSING = 'ERROR_ADDRESS_MISSING';
  
  public const ERROR_CODE_DETAIL_ERROR_INVALID_CONFIRMATION_CODE = 'ERROR_INVALID_CONFIRMATION_CODE';
  
  public const ERROR_CODE_DETAIL_ERROR_CERTIFICATE_ERROR = 'ERROR_CERTIFICATE_ERROR';
  
  public const ERROR_CODE_DETAIL_ERROR_NO_PROFILES_AVAILABLE = 'ERROR_NO_PROFILES_AVAILABLE';
  
  public const ERROR_CODE_DETAIL_ERROR_CONNECTION_ERROR = 'ERROR_CONNECTION_ERROR';
  
  public const ERROR_CODE_DETAIL_ERROR_INVALID_RESPONSE = 'ERROR_INVALID_RESPONSE';
  
  public const ERROR_CODE_DETAIL_ERROR_CARRIER_LOCKED = 'ERROR_CARRIER_LOCKED';
  
  public const ERROR_CODE_DETAIL_ERROR_DISALLOWED_BY_PPR = 'ERROR_DISALLOWED_BY_PPR';
  
  public const ERROR_CODE_DETAIL_ERROR_INVALID_ACTIVATION_CODE = 'ERROR_INVALID_ACTIVATION_CODE';
  
  public const ERROR_CODE_DETAIL_ERROR_INCOMPATIBLE_CARRIER = 'ERROR_INCOMPATIBLE_CARRIER';
  
  public const ERROR_CODE_DETAIL_ERROR_OPERATION_BUSY = 'ERROR_OPERATION_BUSY';
  
  public const ERROR_CODE_DETAIL_ERROR_INSTALL_PROFILE = 'ERROR_INSTALL_PROFILE';
  
  public const ERROR_CODE_DETAIL_ERROR_EUICC_INSUFFICIENT_MEMORY = 'ERROR_EUICC_INSUFFICIENT_MEMORY';
  
  public const ERROR_CODE_DETAIL_ERROR_INVALID_PORT = 'ERROR_INVALID_PORT';
  
  public const ERROR_CODE_DETAIL_ERROR_SIM_MISSING = 'ERROR_SIM_MISSING';
  
  public const OPERATION_CODE_DETAIL_OPERATION_CODE_DETAIL_UNSPECIFIED = 'OPERATION_CODE_DETAIL_UNSPECIFIED';
  
  public const OPERATION_CODE_DETAIL_OPERATION_SYSTEM = 'OPERATION_SYSTEM';
  
  public const OPERATION_CODE_DETAIL_OPERATION_SIM_SLOT = 'OPERATION_SIM_SLOT';
  
  public const OPERATION_CODE_DETAIL_OPERATION_EUICC_CARD = 'OPERATION_EUICC_CARD';
  
  public const OPERATION_CODE_DETAIL_OPERATION_SMDX = 'OPERATION_SMDX';
  
  public const OPERATION_CODE_DETAIL_OPERATION_SWITCH = 'OPERATION_SWITCH';
  
  public const OPERATION_CODE_DETAIL_OPERATION_DOWNLOAD = 'OPERATION_DOWNLOAD';
  
  public const OPERATION_CODE_DETAIL_OPERATION_METADATA = 'OPERATION_METADATA';
  
  public const OPERATION_CODE_DETAIL_OPERATION_EUICC_GSMA = 'OPERATION_EUICC_GSMA';
  
  public const OPERATION_CODE_DETAIL_OPERATION_APDU = 'OPERATION_APDU';
  
  public const OPERATION_CODE_DETAIL_OPERATION_SMDX_SUBJECT_REASON_CODE = 'OPERATION_SMDX_SUBJECT_REASON_CODE';
  
  public const OPERATION_CODE_DETAIL_OPERATION_HTTP = 'OPERATION_HTTP';
  
  public $errorCode;
  
  public $errorCodeDetail;
  
  public $operationCode;
  
  public $operationCodeDetail;

  
  public function setErrorCode($errorCode)
  {
    $this->errorCode = $errorCode;
  }
  
  public function getErrorCode()
  {
    return $this->errorCode;
  }
  
  public function setErrorCodeDetail($errorCodeDetail)
  {
    $this->errorCodeDetail = $errorCodeDetail;
  }
  
  public function getErrorCodeDetail()
  {
    return $this->errorCodeDetail;
  }
  
  public function setOperationCode($operationCode)
  {
    $this->operationCode = $operationCode;
  }
  
  public function getOperationCode()
  {
    return $this->operationCode;
  }
  
  public function setOperationCodeDetail($operationCodeDetail)
  {
    $this->operationCodeDetail = $operationCodeDetail;
  }
  
  public function getOperationCodeDetail()
  {
    return $this->operationCodeDetail;
  }
}


class_alias(InternalErrorDetails::class, 'Google_Service_AndroidManagement_InternalErrorDetails');
