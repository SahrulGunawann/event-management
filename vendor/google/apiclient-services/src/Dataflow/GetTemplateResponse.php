<?php


namespace Google\Service\Dataflow;

class GetTemplateResponse extends \Google\Model
{
  
  public const TEMPLATE_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TEMPLATE_TYPE_LEGACY = 'LEGACY';
  
  public const TEMPLATE_TYPE_FLEX = 'FLEX';
  protected $metadataType = TemplateMetadata::class;
  protected $metadataDataType = '';
  protected $runtimeMetadataType = RuntimeMetadata::class;
  protected $runtimeMetadataDataType = '';
  protected $statusType = Status::class;
  protected $statusDataType = '';
  
  public $templateType;

  
  public function setMetadata(TemplateMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setRuntimeMetadata(RuntimeMetadata $runtimeMetadata)
  {
    $this->runtimeMetadata = $runtimeMetadata;
  }
  
  public function getRuntimeMetadata()
  {
    return $this->runtimeMetadata;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTemplateType($templateType)
  {
    $this->templateType = $templateType;
  }
  
  public function getTemplateType()
  {
    return $this->templateType;
  }
}


class_alias(GetTemplateResponse::class, 'Google_Service_Dataflow_GetTemplateResponse');
