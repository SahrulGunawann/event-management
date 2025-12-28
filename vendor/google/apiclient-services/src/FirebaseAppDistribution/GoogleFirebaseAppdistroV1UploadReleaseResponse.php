<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1UploadReleaseResponse extends \Google\Model
{
  
  public const RESULT_UPLOAD_RELEASE_RESULT_UNSPECIFIED = 'UPLOAD_RELEASE_RESULT_UNSPECIFIED';
  
  public const RESULT_RELEASE_CREATED = 'RELEASE_CREATED';
  
  public const RESULT_RELEASE_UPDATED = 'RELEASE_UPDATED';
  
  public const RESULT_RELEASE_UNMODIFIED = 'RELEASE_UNMODIFIED';
  protected $releaseType = GoogleFirebaseAppdistroV1Release::class;
  protected $releaseDataType = '';
  
  public $result;

  
  public function setRelease(GoogleFirebaseAppdistroV1Release $release)
  {
    $this->release = $release;
  }
  
  public function getRelease()
  {
    return $this->release;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
}


class_alias(GoogleFirebaseAppdistroV1UploadReleaseResponse::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1UploadReleaseResponse');
