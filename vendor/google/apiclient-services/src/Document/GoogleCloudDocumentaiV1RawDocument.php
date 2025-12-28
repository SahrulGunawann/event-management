<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1RawDocument extends \Google\Model
{
  
  public $content;
  
  public $displayName;
  
  public $mimeType;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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


class_alias(GoogleCloudDocumentaiV1RawDocument::class, 'Google_Service_Document_GoogleCloudDocumentaiV1RawDocument');
