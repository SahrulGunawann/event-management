<?php


namespace Google\Service\CloudHealthcare;

class ImportResourcesRequest extends \Google\Model
{
  
  public const CONTENT_STRUCTURE_CONTENT_STRUCTURE_UNSPECIFIED = 'CONTENT_STRUCTURE_UNSPECIFIED';
  
  public const CONTENT_STRUCTURE_BUNDLE = 'BUNDLE';
  
  public const CONTENT_STRUCTURE_RESOURCE = 'RESOURCE';
  
  public const CONTENT_STRUCTURE_BUNDLE_PRETTY = 'BUNDLE_PRETTY';
  
  public const CONTENT_STRUCTURE_RESOURCE_PRETTY = 'RESOURCE_PRETTY';
  
  public $contentStructure;
  protected $gcsSourceType = GoogleCloudHealthcareV1FhirGcsSource::class;
  protected $gcsSourceDataType = '';

  
  public function setContentStructure($contentStructure)
  {
    $this->contentStructure = $contentStructure;
  }
  
  public function getContentStructure()
  {
    return $this->contentStructure;
  }
  
  public function setGcsSource(GoogleCloudHealthcareV1FhirGcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
}


class_alias(ImportResourcesRequest::class, 'Google_Service_CloudHealthcare_ImportResourcesRequest');
