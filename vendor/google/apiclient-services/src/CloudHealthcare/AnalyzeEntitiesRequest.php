<?php


namespace Google\Service\CloudHealthcare;

class AnalyzeEntitiesRequest extends \Google\Collection
{
  
  public const ALTERNATIVE_OUTPUT_FORMAT_ALTERNATIVE_OUTPUT_FORMAT_UNSPECIFIED = 'ALTERNATIVE_OUTPUT_FORMAT_UNSPECIFIED';
  
  public const ALTERNATIVE_OUTPUT_FORMAT_FHIR_BUNDLE = 'FHIR_BUNDLE';
  protected $collection_key = 'licensedVocabularies';
  
  public $alternativeOutputFormat;
  
  public $documentContent;
  
  public $licensedVocabularies;

  
  public function setAlternativeOutputFormat($alternativeOutputFormat)
  {
    $this->alternativeOutputFormat = $alternativeOutputFormat;
  }
  
  public function getAlternativeOutputFormat()
  {
    return $this->alternativeOutputFormat;
  }
  
  public function setDocumentContent($documentContent)
  {
    $this->documentContent = $documentContent;
  }
  
  public function getDocumentContent()
  {
    return $this->documentContent;
  }
  
  public function setLicensedVocabularies($licensedVocabularies)
  {
    $this->licensedVocabularies = $licensedVocabularies;
  }
  
  public function getLicensedVocabularies()
  {
    return $this->licensedVocabularies;
  }
}


class_alias(AnalyzeEntitiesRequest::class, 'Google_Service_CloudHealthcare_AnalyzeEntitiesRequest');
