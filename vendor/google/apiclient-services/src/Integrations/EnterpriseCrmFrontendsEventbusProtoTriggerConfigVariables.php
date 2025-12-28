<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoTriggerConfigVariables extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoTriggerConfigVariables::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoTriggerConfigVariables');
