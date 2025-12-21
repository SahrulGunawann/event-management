<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoMappedField extends \Google\Model
{
  protected $inputFieldType = EnterpriseCrmEventbusProtoField::class;
  protected $inputFieldDataType = '';
  protected $outputFieldType = EnterpriseCrmEventbusProtoField::class;
  protected $outputFieldDataType = '';

  
  public function setInputField(EnterpriseCrmEventbusProtoField $inputField)
  {
    $this->inputField = $inputField;
  }
  
  public function getInputField()
  {
    return $this->inputField;
  }
  
  public function setOutputField(EnterpriseCrmEventbusProtoField $outputField)
  {
    $this->outputField = $outputField;
  }
  
  public function getOutputField()
  {
    return $this->outputField;
  }
}


class_alias(EnterpriseCrmEventbusProtoMappedField::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoMappedField');
