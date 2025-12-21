<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1GcsIngestPipeline extends \Google\Model
{
  
  public $inputPath;
  protected $pipelineConfigType = GoogleCloudContentwarehouseV1IngestPipelineConfig::class;
  protected $pipelineConfigDataType = '';
  
  public $processorType;
  
  public $schemaName;
  
  public $skipIngestedDocuments;

  
  public function setInputPath($inputPath)
  {
    $this->inputPath = $inputPath;
  }
  
  public function getInputPath()
  {
    return $this->inputPath;
  }
  
  public function setPipelineConfig(GoogleCloudContentwarehouseV1IngestPipelineConfig $pipelineConfig)
  {
    $this->pipelineConfig = $pipelineConfig;
  }
  
  public function getPipelineConfig()
  {
    return $this->pipelineConfig;
  }
  
  public function setProcessorType($processorType)
  {
    $this->processorType = $processorType;
  }
  
  public function getProcessorType()
  {
    return $this->processorType;
  }
  
  public function setSchemaName($schemaName)
  {
    $this->schemaName = $schemaName;
  }
  
  public function getSchemaName()
  {
    return $this->schemaName;
  }
  
  public function setSkipIngestedDocuments($skipIngestedDocuments)
  {
    $this->skipIngestedDocuments = $skipIngestedDocuments;
  }
  
  public function getSkipIngestedDocuments()
  {
    return $this->skipIngestedDocuments;
  }
}


class_alias(GoogleCloudContentwarehouseV1GcsIngestPipeline::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1GcsIngestPipeline');
