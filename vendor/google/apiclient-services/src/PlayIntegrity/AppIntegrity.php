<?php


namespace Google\Service\PlayIntegrity;

class AppIntegrity extends \Google\Collection
{
  
  public const APP_RECOGNITION_VERDICT_UNKNOWN = 'UNKNOWN';
  
  public const APP_RECOGNITION_VERDICT_PLAY_RECOGNIZED = 'PLAY_RECOGNIZED';
  
  public const APP_RECOGNITION_VERDICT_UNRECOGNIZED_VERSION = 'UNRECOGNIZED_VERSION';
  
  public const APP_RECOGNITION_VERDICT_UNEVALUATED = 'UNEVALUATED';
  protected $collection_key = 'certificateSha256Digest';
  
  public $appRecognitionVerdict;
  
  public $certificateSha256Digest;
  
  public $packageName;
  
  public $versionCode;

  
  public function setAppRecognitionVerdict($appRecognitionVerdict)
  {
    $this->appRecognitionVerdict = $appRecognitionVerdict;
  }
  
  public function getAppRecognitionVerdict()
  {
    return $this->appRecognitionVerdict;
  }
  
  public function setCertificateSha256Digest($certificateSha256Digest)
  {
    $this->certificateSha256Digest = $certificateSha256Digest;
  }
  
  public function getCertificateSha256Digest()
  {
    return $this->certificateSha256Digest;
  }
  
  public function setPackageName($packageName)
  {
    $this->packageName = $packageName;
  }
  
  public function getPackageName()
  {
    return $this->packageName;
  }
  
  public function setVersionCode($versionCode)
  {
    $this->versionCode = $versionCode;
  }
  
  public function getVersionCode()
  {
    return $this->versionCode;
  }
}


class_alias(AppIntegrity::class, 'Google_Service_PlayIntegrity_AppIntegrity');
