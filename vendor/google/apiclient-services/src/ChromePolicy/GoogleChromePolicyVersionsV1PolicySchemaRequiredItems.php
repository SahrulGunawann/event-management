<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1PolicySchemaRequiredItems extends \Google\Collection
{
  protected $collection_key = 'requiredFields';
  
  public $fieldConditions;
  
  public $requiredFields;

  
  public function setFieldConditions($fieldConditions)
  {
    $this->fieldConditions = $fieldConditions;
  }
  
  public function getFieldConditions()
  {
    return $this->fieldConditions;
  }
  
  public function setRequiredFields($requiredFields)
  {
    $this->requiredFields = $requiredFields;
  }
  
  public function getRequiredFields()
  {
    return $this->requiredFields;
  }
}


class_alias(GoogleChromePolicyVersionsV1PolicySchemaRequiredItems::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1PolicySchemaRequiredItems');
