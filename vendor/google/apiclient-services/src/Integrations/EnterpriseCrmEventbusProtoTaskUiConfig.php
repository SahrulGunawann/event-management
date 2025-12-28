<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoTaskUiConfig extends \Google\Collection
{
  protected $collection_key = 'taskUiModuleConfigs';
  protected $taskUiModuleConfigsType = EnterpriseCrmEventbusProtoTaskUiModuleConfig::class;
  protected $taskUiModuleConfigsDataType = 'array';

  
  public function setTaskUiModuleConfigs($taskUiModuleConfigs)
  {
    $this->taskUiModuleConfigs = $taskUiModuleConfigs;
  }
  
  public function getTaskUiModuleConfigs()
  {
    return $this->taskUiModuleConfigs;
  }
}


class_alias(EnterpriseCrmEventbusProtoTaskUiConfig::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoTaskUiConfig');
