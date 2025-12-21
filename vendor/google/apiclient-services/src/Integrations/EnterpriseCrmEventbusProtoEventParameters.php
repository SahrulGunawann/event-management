<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoEventParameters extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $parametersType = EnterpriseCrmEventbusProtoParameterEntry::class;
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


class_alias(EnterpriseCrmEventbusProtoEventParameters::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoEventParameters');
