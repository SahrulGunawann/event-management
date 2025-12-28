<?php


namespace Google\Service\Integrations;

class EnterpriseCrmFrontendsEventbusProtoParamSpecsMessage extends \Google\Collection
{
  protected $collection_key = 'parameters';
  protected $parametersType = EnterpriseCrmFrontendsEventbusProtoParamSpecEntry::class;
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


class_alias(EnterpriseCrmFrontendsEventbusProtoParamSpecsMessage::class, 'Google_Service_Integrations_EnterpriseCrmFrontendsEventbusProtoParamSpecsMessage');
