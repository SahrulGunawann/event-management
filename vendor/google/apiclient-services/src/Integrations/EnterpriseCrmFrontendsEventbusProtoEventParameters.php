<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoEventParameters extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $parametersType = EnterpriseCrmFrontendsEventbusProtoParameterEntry::class;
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


class_alias(EnterpriseCrmFrontendsEventbusProtoEventParameters::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoEventParameters');
