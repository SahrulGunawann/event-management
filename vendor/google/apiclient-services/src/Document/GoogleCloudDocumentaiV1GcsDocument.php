<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1GcsDocument extends \Google\Model
{
  
  public $gcsUri;
  
  public $mimeType;

  
  public function setGcsUri($gcsUri)
  {
    $this->gcsUri = $gcsUri;
  }
  
  public function getGcsUri()
  {
    return $this->gcsUri;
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


class_alias(GoogleCloudDocumentaiV1GcsDocument::class, 'Google_Service_Document_GoogleCloudDocumentaiV1GcsDocument');
