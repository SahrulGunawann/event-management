<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyV1PolicySchemaFieldDependencies extends \Google\Model
{
  
  public $sourceField;
  
  public $sourceFieldValue;

  
  public function setSourceField($sourceField)
  {
    $this->sourceField = $sourceField;
  }
  
  public function getSourceField()
  {
    return $this->sourceField;
  }
  
  public function setSourceFieldValue($sourceFieldValue)
  {
    $this->sourceFieldValue = $sourceFieldValue;
  }
  
  public function getSourceFieldValue()
  {
    return $this->sourceFieldValue;
  }
}


class_alias(GoogleChromePolicyV1PolicySchemaFieldDependencies::class, 'Google_Service_ChromePolicy_GoogleChromePolicyV1PolicySchemaFieldDependencies');
