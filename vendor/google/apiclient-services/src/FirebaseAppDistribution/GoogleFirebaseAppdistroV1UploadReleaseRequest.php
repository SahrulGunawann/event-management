<?php


namespace Google\Service\FirebaseAppDistribution;

class GoogleFirebaseAppdistroV1UploadReleaseRequest extends \Google\Model
{
  protected $blobType = GdataMedia::class;
  protected $blobDataType = '';

  
  public function setBlob(GdataMedia $blob)
  {
    $this->blob = $blob;
  }
  
  public function getBlob()
  {
    return $this->blob;
  }
}


class_alias(GoogleFirebaseAppdistroV1UploadReleaseRequest::class, 'Google_Service_FirebaseAppDistribution_GoogleFirebaseAppdistroV1UploadReleaseRequest');
