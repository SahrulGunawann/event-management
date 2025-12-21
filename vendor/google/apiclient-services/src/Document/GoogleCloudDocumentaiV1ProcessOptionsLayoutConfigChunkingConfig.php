<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ProcessOptionsLayoutConfigChunkingConfig extends \Google\Model
{
  
  public $chunkSize;
  
  public $includeAncestorHeadings;

  
  public function setChunkSize($chunkSize)
  {
    $this->chunkSize = $chunkSize;
  }
  
  public function getChunkSize()
  {
    return $this->chunkSize;
  }
  
  public function setIncludeAncestorHeadings($includeAncestorHeadings)
  {
    $this->includeAncestorHeadings = $includeAncestorHeadings;
  }
  
  public function getIncludeAncestorHeadings()
  {
    return $this->includeAncestorHeadings;
  }
}


class_alias(GoogleCloudDocumentaiV1ProcessOptionsLayoutConfigChunkingConfig::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ProcessOptionsLayoutConfigChunkingConfig');
