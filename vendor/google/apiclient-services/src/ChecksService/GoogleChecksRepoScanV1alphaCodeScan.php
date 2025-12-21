<?php


namespace Google\Service\ChecksService;

class GoogleChecksRepoScanV1alphaCodeScan extends \Google\Collection
{
  protected $collection_key = 'dataTypeClassifications';
  protected $dataTypeClassificationsType = GoogleChecksRepoScanV1alphaCodeScanDataTypeClassification::class;
  protected $dataTypeClassificationsDataType = 'array';
  protected $sourceCodeType = GoogleChecksRepoScanV1alphaSourceCode::class;
  protected $sourceCodeDataType = '';

  
  public function setDataTypeClassifications($dataTypeClassifications)
  {
    $this->dataTypeClassifications = $dataTypeClassifications;
  }
  
  public function getDataTypeClassifications()
  {
    return $this->dataTypeClassifications;
  }
  
  public function setSourceCode(GoogleChecksRepoScanV1alphaSourceCode $sourceCode)
  {
    $this->sourceCode = $sourceCode;
  }
  
  public function getSourceCode()
  {
    return $this->sourceCode;
  }
}


class_alias(GoogleChecksRepoScanV1alphaCodeScan::class, 'Google_Service_ChecksService_GoogleChecksRepoScanV1alphaCodeScan');
