<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1VideoPayload extends \Google\Collection
{
  protected $collection_key = 'videoThumbnails';
  
  public $frameRate;
  
  public $mimeType;
  
  public $signedUri;
  protected $videoThumbnailsType = GoogleCloudDatalabelingV1beta1VideoThumbnail::class;
  protected $videoThumbnailsDataType = 'array';
  
  public $videoUri;

  
  public function setFrameRate($frameRate)
  {
    $this->frameRate = $frameRate;
  }
  
  public function getFrameRate()
  {
    return $this->frameRate;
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
  
  public function setVideoThumbnails($videoThumbnails)
  {
    $this->videoThumbnails = $videoThumbnails;
  }
  
  public function getVideoThumbnails()
  {
    return $this->videoThumbnails;
  }
  
  public function setVideoUri($videoUri)
  {
    $this->videoUri = $videoUri;
  }
  
  public function getVideoUri()
  {
    return $this->videoUri;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1VideoPayload::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1VideoPayload');
