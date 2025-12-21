<?php


namespace Google\Service\CloudHealthcare;

class Hl7SchemaConfig extends \Google\Collection
{
  protected $collection_key = 'version';
  protected $messageSchemaConfigsType = SchemaGroup::class;
  protected $messageSchemaConfigsDataType = 'map';
  protected $versionType = VersionSource::class;
  protected $versionDataType = 'array';

  
  public function setMessageSchemaConfigs($messageSchemaConfigs)
  {
    $this->messageSchemaConfigs = $messageSchemaConfigs;
  }
  
  public function getMessageSchemaConfigs()
  {
    return $this->messageSchemaConfigs;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(Hl7SchemaConfig::class, 'Google_Service_CloudHealthcare_Hl7SchemaConfig');
