<?php


namespace Google\Service\ChecksService;

class GoogleChecksReportV1alphaAnalyzeUploadRequest extends \Google\Model
{
  
  public const APP_BINARY_FILE_TYPE_APP_BINARY_FILE_TYPE_UNSPECIFIED = 'APP_BINARY_FILE_TYPE_UNSPECIFIED';
  
  public const APP_BINARY_FILE_TYPE_ANDROID_APK = 'ANDROID_APK';
  
  public const APP_BINARY_FILE_TYPE_ANDROID_AAB = 'ANDROID_AAB';
  
  public const APP_BINARY_FILE_TYPE_IOS_IPA = 'IOS_IPA';
  
  public $appBinaryFileType;
  
  public $codeReferenceId;

  
  public function setAppBinaryFileType($appBinaryFileType)
  {
    $this->appBinaryFileType = $appBinaryFileType;
  }
  
  public function getAppBinaryFileType()
  {
    return $this->appBinaryFileType;
  }
  
  public function setCodeReferenceId($codeReferenceId)
  {
    $this->codeReferenceId = $codeReferenceId;
  }
  
  public function getCodeReferenceId()
  {
    return $this->codeReferenceId;
  }
}


class_alias(GoogleChecksReportV1alphaAnalyzeUploadRequest::class, 'Google_Service_ChecksService_GoogleChecksReportV1alphaAnalyzeUploadRequest');
