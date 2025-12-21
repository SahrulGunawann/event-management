<?php


namespace Google\Service\Walletobjects;

class TransitObjectUploadRotatingBarcodeValuesRequest extends \Google\Model
{
  protected $blobType = Media::class;
  protected $blobDataType = '';
  protected $mediaRequestInfoType = MediaRequestInfo::class;
  protected $mediaRequestInfoDataType = '';

  
  public function setBlob(Media $blob)
  {
    $this->blob = $blob;
  }
  
  public function getBlob()
  {
    return $this->blob;
  }
  
  public function setMediaRequestInfo(MediaRequestInfo $mediaRequestInfo)
  {
    $this->mediaRequestInfo = $mediaRequestInfo;
  }
  
  public function getMediaRequestInfo()
  {
    return $this->mediaRequestInfo;
  }
}


class_alias(TransitObjectUploadRotatingBarcodeValuesRequest::class, 'Google_Service_Walletobjects_TransitObjectUploadRotatingBarcodeValuesRequest');
