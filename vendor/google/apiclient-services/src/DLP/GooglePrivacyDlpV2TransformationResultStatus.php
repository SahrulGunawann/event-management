<?php


namespace Google\Service\DLP;

class GooglePrivacyDlpV2TransformationResultStatus extends \Google\Model
{
  
  public const RESULT_STATUS_TYPE_STATE_TYPE_UNSPECIFIED = 'STATE_TYPE_UNSPECIFIED';
  
  public const RESULT_STATUS_TYPE_INVALID_TRANSFORM = 'INVALID_TRANSFORM';
  
  public const RESULT_STATUS_TYPE_BIGQUERY_MAX_ROW_SIZE_EXCEEDED = 'BIGQUERY_MAX_ROW_SIZE_EXCEEDED';
  
  public const RESULT_STATUS_TYPE_METADATA_UNRETRIEVABLE = 'METADATA_UNRETRIEVABLE';
  
  public const RESULT_STATUS_TYPE_SUCCESS = 'SUCCESS';
  protected $detailsType = GoogleRpcStatus::class;
  protected $detailsDataType = '';
  
  public $resultStatusType;

  
  public function setDetails(GoogleRpcStatus $details)
  {
    $this->details = $details;
  }
  
  public function getDetails()
  {
    return $this->details;
  }
  
  public function setResultStatusType($resultStatusType)
  {
    $this->resultStatusType = $resultStatusType;
  }
  
  public function getResultStatusType()
  {
    return $this->resultStatusType;
  }
}


class_alias(GooglePrivacyDlpV2TransformationResultStatus::class, 'Google_Service_DLP_GooglePrivacyDlpV2TransformationResultStatus');
