<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoTeardown extends \Google\Collection
{
  protected $collection_key = 'teardownTaskConfigs';
  protected $teardownTaskConfigsType = EnterpriseCrmEventbusProtoTeardownTaskConfig::class;
  protected $teardownTaskConfigsDataType = 'array';

  
  public function setTeardownTaskConfigs($teardownTaskConfigs)
  {
    $this->teardownTaskConfigs = $teardownTaskConfigs;
  }
  
  public function getTeardownTaskConfigs()
  {
    return $this->teardownTaskConfigs;
  }
}


class_alias(EnterpriseCrmEventbusProtoTeardown::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoTeardown');
