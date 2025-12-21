<?php


namespace Google\Service\DataCatalog;

class GoogleCloudDatacatalogV1beta1GcsFilesetSpec extends \Google\Collection
{
  protected $collection_key = 'sampleGcsFileSpecs';
  public $filePatterns;
  protected $sampleGcsFileSpecsType = GoogleCloudDatacatalogV1beta1GcsFileSpec::class;
  protected $sampleGcsFileSpecsDataType = 'array';

  public function setFilePatterns($filePatterns)
  {
    $this->filePatterns = $filePatterns;
  }
  public function getFilePatterns()
  {
    return $this->filePatterns;
  }
  
  public function setSampleGcsFileSpecs($sampleGcsFileSpecs)
  {
    $this->sampleGcsFileSpecs = $sampleGcsFileSpecs;
  }
  
  public function getSampleGcsFileSpecs()
  {
    return $this->sampleGcsFileSpecs;
  }
}


class_alias(GoogleCloudDatacatalogV1beta1GcsFilesetSpec::class, 'Google_Service_DataCatalog_GoogleCloudDatacatalogV1beta1GcsFilesetSpec');
