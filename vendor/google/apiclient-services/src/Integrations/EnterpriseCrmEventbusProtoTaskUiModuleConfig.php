<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoTaskUiModuleConfig extends \Google\Model
{
  
  public const MODULE_ID_UNSPECIFIED_TASK_MODULE = 'UNSPECIFIED_TASK_MODULE';
  
  public const MODULE_ID_LABEL = 'LABEL';
  
  public const MODULE_ID_ERROR_HANDLING = 'ERROR_HANDLING';
  
  public const MODULE_ID_TASK_PARAM_TABLE = 'TASK_PARAM_TABLE';
  
  public const MODULE_ID_TASK_PARAM_FORM = 'TASK_PARAM_FORM';
  
  public const MODULE_ID_PRECONDITION = 'PRECONDITION';
  
  public const MODULE_ID_SCRIPT_EDITOR = 'SCRIPT_EDITOR';
  
  public const MODULE_ID_RPC = 'RPC';
  
  public const MODULE_ID_TASK_SUMMARY = 'TASK_SUMMARY';
  
  public const MODULE_ID_SUSPENSION = 'SUSPENSION';
  
  public const MODULE_ID_RPC_TYPED = 'RPC_TYPED';
  
  public const MODULE_ID_SUB_WORKFLOW = 'SUB_WORKFLOW';
  
  public const MODULE_ID_APPS_SCRIPT_NAVIGATOR = 'APPS_SCRIPT_NAVIGATOR';
  
  public const MODULE_ID_SUB_WORKFLOW_FOR_EACH_LOOP = 'SUB_WORKFLOW_FOR_EACH_LOOP';
  
  public const MODULE_ID_FIELD_MAPPING = 'FIELD_MAPPING';
  
  public const MODULE_ID_README = 'README';
  
  public const MODULE_ID_REST_CALLER = 'REST_CALLER';
  
  public const MODULE_ID_SUB_WORKFLOW_SCATTER_GATHER = 'SUB_WORKFLOW_SCATTER_GATHER';
  
  public const MODULE_ID_CLOUD_SQL = 'CLOUD_SQL';
  
  public const MODULE_ID_GENERIC_CONNECTOR_TASK = 'GENERIC_CONNECTOR_TASK';
  
  public $moduleId;

  
  public function setModuleId($moduleId)
  {
    $this->moduleId = $moduleId;
  }
  
  public function getModuleId()
  {
    return $this->moduleId;
  }
}


class_alias(EnterpriseCrmEventbusProtoTaskUiModuleConfig::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoTaskUiModuleConfig');
