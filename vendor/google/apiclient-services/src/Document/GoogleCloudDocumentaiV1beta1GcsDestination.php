<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1beta1GcsDestination extends \Google\Model
{
  
  public $uri;

  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDocumentaiV1beta1GcsDestination::class, 'Google_Service_Document_GoogleCloudDocumentaiV1beta1GcsDestination');
