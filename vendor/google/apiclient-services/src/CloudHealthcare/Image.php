<?php


namespace Google\Service\CloudHealthcare;

class Image extends \Google\Model
{
  
  public $gcsUri;
  
  public $rawBytes;

  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
  }
  
  public function setRawBytes($rawBytes)
  {
    $this->rawBytes = $rawBytes;
  }
  
  public function getRawBytes()
  {
    return $this->rawBytes;
  }
}


class_alias(Image::class, 'Google_Service_CloudHealthcare_Image');
