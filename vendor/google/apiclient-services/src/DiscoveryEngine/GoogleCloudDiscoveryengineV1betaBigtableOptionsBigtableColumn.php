<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1betaBigtableOptionsBigtableColumn extends \Google\Model
{
  
  public $encoding;
  
  public $fieldName;
  
  public $qualifier;
  
  public $type;

  
  public function setEncoding($encoding)
  {
    $this->encoding = $encoding;
  }
  
  public function getEncoding()
  {
    return $this->encoding;
  }
  
  public function setFieldName($fieldName)
  {
    $this->fieldName = $fieldName;
  }
  
  public function getFieldName()
  {
    return $this->fieldName;
  }
  
  public function setQualifier($qualifier)
  {
    $this->qualifier = $qualifier;
  }
  
  public function getQualifier()
  {
    return $this->qualifier;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDiscoveryengineV1betaBigtableOptionsBigtableColumn::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1betaBigtableOptionsBigtableColumn');
