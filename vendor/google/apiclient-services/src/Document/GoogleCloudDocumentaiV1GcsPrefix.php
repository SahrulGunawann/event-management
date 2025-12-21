<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1GcsPrefix extends \Google\Model
{
  
  public $gcsUriPrefix;

  
  public function setGcsUriPrefix($gcsUriPrefix)
  {
    $this->gcsUriPrefix = $gcsUriPrefix;
  }
  
  public function getGcsUriPrefix()
  {
    return $this->gcsUriPrefix;
  }
}


class_alias(GoogleCloudDocumentaiV1GcsPrefix::class, 'Google_Service_Document_GoogleCloudDocumentaiV1GcsPrefix');
