<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoTaskEntity extends \Google\Model
{
  
  public const TASK_TYPE_TASK = 'TASK';
  
  public const TASK_TYPE_ASIS_TEMPLATE = 'ASIS_TEMPLATE';
  
  public const TASK_TYPE_IO_TEMPLATE = 'IO_TEMPLATE';
  
  public $disabledForVpcSc;
  protected $metadataType = EnterpriseCrmEventbusProtoTaskMetadata::class;
  protected $metadataDataType = '';
  protected $paramSpecsType = EnterpriseCrmFrontendsEventbusProtoParamSpecsMessage::class;
  protected $paramSpecsDataType = '';
  protected $statsType = EnterpriseCrmEventbusStats::class;
  protected $statsDataType = '';
  
  public $taskType;
  protected $uiConfigType = EnterpriseCrmEventbusProtoTaskUiConfig::class;
  protected $uiConfigDataType = '';

  
  public function setDisabledForVpcSc($disabledForVpcSc)
  {
    $this->disabledForVpcSc = $disabledForVpcSc;
  }
  
  public function getDisabledForVpcSc()
  {
    return $this->disabledForVpcSc;
  }
  
  public function setMetadata(EnterpriseCrmEventbusProtoTaskMetadata $metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setParamSpecs(EnterpriseCrmFrontendsEventbusProtoParamSpecsMessage $paramSpecs)
  {
    $this->paramSpecs = $paramSpecs;
  }
  
  public function getParamSpecs()
  {
    return $this->paramSpecs;
  }
  
  public function setStats(EnterpriseCrmEventbusStats $stats)
  {
    $this->stats = $stats;
  }
  
  public function getStats()
  {
    return $this->stats;
  }
  
  public function setTaskType($taskType)
  {
    $this->taskType = $taskType;
  }
  
  public function getTaskType()
  {
    return $this->taskType;
  }
  
  public function setUiConfig(EnterpriseCrmEventbusProtoTaskUiConfig $uiConfig)
  {
    $this->uiConfig = $uiConfig;
  }
  
  public function getUiConfig()
  {
    return $this->uiConfig;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoTaskEntity::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoTaskEntity');
