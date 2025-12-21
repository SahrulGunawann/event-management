<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3RevisionRef extends \Google\Model
{
  
  public const REVISION_CASE_REVISION_CASE_UNSPECIFIED = 'REVISION_CASE_UNSPECIFIED';
  
  public const REVISION_CASE_LATEST_HUMAN_REVIEW = 'LATEST_HUMAN_REVIEW';
  
  public const REVISION_CASE_LATEST_TIMESTAMP = 'LATEST_TIMESTAMP';
  
  public const REVISION_CASE_BASE_OCR_REVISION = 'BASE_OCR_REVISION';
  
  public $latestProcessorVersion;
  
  public $revisionCase;
  
  public $revisionId;

  
  public function setLatestProcessorVersion($latestProcessorVersion)
  {
    $this->latestProcessorVersion = $latestProcessorVersion;
  }
  
  public function getLatestProcessorVersion()
  {
    return $this->latestProcessorVersion;
  }
  
  public function setRevisionCase($revisionCase)
  {
    $this->revisionCase = $revisionCase;
  }
  
  public function getRevisionCase()
  {
    return $this->revisionCase;
  }
  
  public function setRevisionId($revisionId)
  {
    $this->revisionId = $revisionId;
  }
  
  public function getRevisionId()
  {
    return $this->revisionId;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3RevisionRef::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3RevisionRef');
