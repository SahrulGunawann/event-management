<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoWorkflowParameters extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $parametersType = EnterpriseCrmFrontendsEventbusProtoWorkflowParameterEntry::class;
  protected $parametersDataType = 'array';

  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
}


class_alias(EnterpriseCrmFrontendsEventbusProtoWorkflowParameters::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoWorkflowParameters');
