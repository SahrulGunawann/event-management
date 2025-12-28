<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1MetadataJobExportJobSpec extends \Google\Model
{
  
  public $outputPath;
  protected $scopeType = GoogleCloudDataplexV1MetadataJobExportJobSpecExportJobScope::class;
  protected $scopeDataType = '';

  
  public function setOutputPath($outputPath)
  {
    $this->outputPath = $outputPath;
  }
  
  public function getOutputPath()
  {
    return $this->outputPath;
  }
  
  public function setScope(GoogleCloudDataplexV1MetadataJobExportJobSpecExportJobScope $scope)
  {
    $this->scope = $scope;
  }
  
  public function getScope()
  {
    return $this->scope;
  }
}


class_alias(GoogleCloudDataplexV1MetadataJobExportJobSpec::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1MetadataJobExportJobSpec');
