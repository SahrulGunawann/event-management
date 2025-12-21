<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1p2alpha1GcsDestination extends \Google\Model
{
  
  public $mimeType;
  
  public $outputUri;

  
  public function setMimeType($mimeType)
  {
    $this->mimeType = $mimeType;
  }
  
  public function getMimeType()
  {
    return $this->mimeType;
  }
  
  public function setOutputUri($outputUri)
  {
    $this->outputUri = $outputUri;
  }
  
  public function getOutputUri()
  {
    return $this->outputUri;
  }
}


class_alias(GoogleCloudDatalabelingV1p2alpha1GcsDestination::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1p2alpha1GcsDestination');
