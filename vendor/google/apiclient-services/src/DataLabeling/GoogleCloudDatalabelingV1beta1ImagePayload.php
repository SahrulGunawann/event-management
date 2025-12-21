<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1ImagePayload extends \Google\Model
{
  
  public $imageThumbnail;
  
  public $imageUri;
  
  public $mimeType;
  
  public $signedUri;

  
  public function setImageThumbnail($imageThumbnail)
  {
    $this->imageThumbnail = $imageThumbnail;
  }
  
  public function getImageThumbnail()
  {
    return $this->imageThumbnail;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setSignedUri($signedUri)
  {
    $this->signedUri = $signedUri;
  }
  
  public function getSignedUri()
  {
    return $this->signedUri;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1ImagePayload::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1ImagePayload');
