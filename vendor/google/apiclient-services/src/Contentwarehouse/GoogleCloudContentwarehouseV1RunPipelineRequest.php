<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1RunPipelineRequest extends \Google\Model
{
  protected $exportCdwPipelineType = GoogleCloudContentwarehouseV1ExportToCdwPipeline::class;
  protected $exportCdwPipelineDataType = '';
  protected $gcsIngestPipelineType = GoogleCloudContentwarehouseV1GcsIngestPipeline::class;
  protected $gcsIngestPipelineDataType = '';
  protected $gcsIngestWithDocAiProcessorsPipelineType = GoogleCloudContentwarehouseV1GcsIngestWithDocAiProcessorsPipeline::class;
  protected $gcsIngestWithDocAiProcessorsPipelineDataType = '';
  protected $processWithDocAiPipelineType = GoogleCloudContentwarehouseV1ProcessWithDocAiPipeline::class;
  protected $processWithDocAiPipelineDataType = '';
  protected $requestMetadataType = GoogleCloudContentwarehouseV1RequestMetadata::class;
  protected $requestMetadataDataType = '';

  
  public function setExportCdwPipeline(GoogleCloudContentwarehouseV1ExportToCdwPipeline $exportCdwPipeline)
  {
    $this->exportCdwPipeline = $exportCdwPipeline;
  }
  
  public function getExportCdwPipeline()
  {
    return $this->exportCdwPipeline;
  }
  
  public function setGcsIngestPipeline(GoogleCloudContentwarehouseV1GcsIngestPipeline $gcsIngestPipeline)
  {
    $this->gcsIngestPipeline = $gcsIngestPipeline;
  }
  
  public function getGcsIngestPipeline()
  {
    return $this->gcsIngestPipeline;
  }
  
  public function setGcsIngestWithDocAiProcessorsPipeline(GoogleCloudContentwarehouseV1GcsIngestWithDocAiProcessorsPipeline $gcsIngestWithDocAiProcessorsPipeline)
  {
    $this->gcsIngestWithDocAiProcessorsPipeline = $gcsIngestWithDocAiProcessorsPipeline;
  }
  
  public function getGcsIngestWithDocAiProcessorsPipeline()
  {
    return $this->gcsIngestWithDocAiProcessorsPipeline;
  }
  
  public function setProcessWithDocAiPipeline(GoogleCloudContentwarehouseV1ProcessWithDocAiPipeline $processWithDocAiPipeline)
  {
    $this->processWithDocAiPipeline = $processWithDocAiPipeline;
  }
  
  public function getProcessWithDocAiPipeline()
  {
    return $this->processWithDocAiPipeline;
  }
  
  public function setRequestMetadata(GoogleCloudContentwarehouseV1RequestMetadata $requestMetadata)
  {
    $this->requestMetadata = $requestMetadata;
  }
  
  public function getRequestMetadata()
  {
    return $this->requestMetadata;
  }
}


class_alias(GoogleCloudContentwarehouseV1RunPipelineRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1RunPipelineRequest');
