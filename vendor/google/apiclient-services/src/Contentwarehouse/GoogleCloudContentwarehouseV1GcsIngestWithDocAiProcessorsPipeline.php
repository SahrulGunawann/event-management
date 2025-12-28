<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1GcsIngestWithDocAiProcessorsPipeline extends \Google\Collection
{
  protected $collection_key = 'extractProcessorInfos';
  protected $extractProcessorInfosType = GoogleCloudContentwarehouseV1ProcessorInfo::class;
  protected $extractProcessorInfosDataType = 'array';
  
  public $inputPath;
  protected $pipelineConfigType = GoogleCloudContentwarehouseV1IngestPipelineConfig::class;
  protected $pipelineConfigDataType = '';
  
  public $processorResultsFolderPath;
  
  public $skipIngestedDocuments;
  protected $splitClassifyProcessorInfoType = GoogleCloudContentwarehouseV1ProcessorInfo::class;
  protected $splitClassifyProcessorInfoDataType = '';

  
  public function setExtractProcessorInfos($extractProcessorInfos)
  {
    $this->extractProcessorInfos = $extractProcessorInfos;
  }
  
  public function getExtractProcessorInfos()
  {
    return $this->extractProcessorInfos;
  }
  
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
  
  public function setProcessorResultsFolderPath($processorResultsFolderPath)
  {
    $this->processorResultsFolderPath = $processorResultsFolderPath;
  }
  
  public function getProcessorResultsFolderPath()
  {
    return $this->processorResultsFolderPath;
  }
  
  public function setSkipIngestedDocuments($skipIngestedDocuments)
  {
    $this->skipIngestedDocuments = $skipIngestedDocuments;
  }
  
  public function getSkipIngestedDocuments()
  {
    return $this->skipIngestedDocuments;
  }
  
  public function setSplitClassifyProcessorInfo(GoogleCloudContentwarehouseV1ProcessorInfo $splitClassifyProcessorInfo)
  {
    $this->splitClassifyProcessorInfo = $splitClassifyProcessorInfo;
  }
  
  public function getSplitClassifyProcessorInfo()
  {
    return $this->splitClassifyProcessorInfo;
  }
}


class_alias(GoogleCloudContentwarehouseV1GcsIngestWithDocAiProcessorsPipeline::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1GcsIngestWithDocAiProcessorsPipeline');
