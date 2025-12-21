<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoFieldMappingConfig extends \Google\Collection
{
  protected $collection_key = 'mappedFields';
  protected $mappedFieldsType = EnterpriseCrmEventbusProtoMappedField::class;
  protected $mappedFieldsDataType = 'array';

  
  public function setMappedFields($mappedFields)
  {
    $this->mappedFields = $mappedFields;
  }
  
  public function getMappedFields()
  {
    return $this->mappedFields;
  }
}


class_alias(EnterpriseCrmEventbusProtoFieldMappingConfig::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoFieldMappingConfig');
