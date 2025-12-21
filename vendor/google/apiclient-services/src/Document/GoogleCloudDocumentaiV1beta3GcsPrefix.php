<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta3GcsPrefix extends \Google\Model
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


class_alias(GoogleCloudDocumentaiV1beta3GcsPrefix::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta3GcsPrefix');
