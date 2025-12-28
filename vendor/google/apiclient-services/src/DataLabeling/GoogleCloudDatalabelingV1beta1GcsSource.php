<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1GcsSource extends \Google\Model
{
  
  public $inputUri;
  
  public $mimeType;

  
  public function setInputUri($inputUri)
  {
    $this->inputUri = $inputUri;
  }
  
  public function getInputUri()
  {
    return $this->inputUri;
  }
  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1GcsSource::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1GcsSource');
