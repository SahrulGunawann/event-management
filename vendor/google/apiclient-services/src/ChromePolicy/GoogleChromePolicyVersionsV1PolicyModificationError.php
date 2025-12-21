<?php


namespace Google\Service\ChromePolicy;

class GoogleChromePolicyVersionsV1PolicyModificationError extends \Google\Collection
{
  protected $collection_key = 'fieldErrors';
  
  public $errors;
  protected $fieldErrorsType = GoogleChromePolicyVersionsV1PolicyModificationFieldError::class;
  protected $fieldErrorsDataType = 'array';
  
  public $policySchema;
  protected $policyTargetKeyType = GoogleChromePolicyVersionsV1PolicyTargetKey::class;
  protected $policyTargetKeyDataType = '';

  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setFieldErrors($fieldErrors)
  {
    $this->fieldErrors = $fieldErrors;
  }
  
  public function getFieldErrors()
  {
    return $this->fieldErrors;
  }
  
  public function setPolicySchema($policySchema)
  {
    $this->policySchema = $policySchema;
  }
  
  public function getPolicySchema()
  {
    return $this->policySchema;
  }
  
  public function setPolicyTargetKey(GoogleChromePolicyVersionsV1PolicyTargetKey $policyTargetKey)
  {
    $this->policyTargetKey = $policyTargetKey;
  }
  
  public function getPolicyTargetKey()
  {
    return $this->policyTargetKey;
  }
}


class_alias(GoogleChromePolicyVersionsV1PolicyModificationError::class, 'Google_Service_ChromePolicy_GoogleChromePolicyVersionsV1PolicyModificationError');
