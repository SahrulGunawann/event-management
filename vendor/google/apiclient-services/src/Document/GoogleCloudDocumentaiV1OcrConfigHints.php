<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1OcrConfigHints extends \Google\Collection
{
  protected $collection_key = 'languageHints';
  
  public $languageHints;

  
  public function setLanguageHints($languageHints)
  {
    $this->languageHints = $languageHints;
  }
  
  public function getLanguageHints()
  {
    return $this->languageHints;
  }
}


class_alias(GoogleCloudDocumentaiV1OcrConfigHints::class, 'Google_Service_Document_GoogleCloudDocumentaiV1OcrConfigHints');
