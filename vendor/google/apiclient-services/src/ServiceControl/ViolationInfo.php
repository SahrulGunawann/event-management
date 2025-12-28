<?php


namespace Google\Service\ServiceControl;

class ViolationInfo extends \Google\Model
{
  
  public const POLICY_TYPE_POLICY_TYPE_UNSPECIFIED = 'POLICY_TYPE_UNSPECIFIED';
  
  public const POLICY_TYPE_BOOLEAN_CONSTRAINT = 'BOOLEAN_CONSTRAINT';
  
  public const POLICY_TYPE_LIST_CONSTRAINT = 'LIST_CONSTRAINT';
  
  public const POLICY_TYPE_CUSTOM_CONSTRAINT = 'CUSTOM_CONSTRAINT';
  
  public $checkedValue;
  
  public $constraint;
  
  public $constraintViolationInfo;
  
  public $errorMessage;
  
  public $policyType;

  
  public function setCheckedValue($checkedValue)
  {
    $this->checkedValue = $checkedValue;
  }
  
  public function getCheckedValue()
  {
    return $this->checkedValue;
  }
  
  public function setConstraint($constraint)
  {
    $this->constraint = $constraint;
  }
  
  public function getConstraint()
  {
    return $this->constraint;
  }
  
  public function setConstraintViolationInfo($constraintViolationInfo)
  {
    $this->constraintViolationInfo = $constraintViolationInfo;
  }
  
  public function getConstraintViolationInfo()
  {
    return $this->constraintViolationInfo;
  }
  
  public function setErrorMessage($errorMessage)
  {
    $this->errorMessage = $errorMessage;
  }
  
  public function getErrorMessage()
  {
    return $this->errorMessage;
  }
  
  public function setPolicyType($policyType)
  {
    $this->policyType = $policyType;
  }
  
  public function getPolicyType()
  {
    return $this->policyType;
  }
}


class_alias(ViolationInfo::class, 'Google_Service_ServiceControl_ViolationInfo');
