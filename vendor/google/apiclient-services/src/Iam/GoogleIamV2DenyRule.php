<?php


namespace Google\Service\Iam;

class GoogleIamV2DenyRule extends \Google\Collection
{
  protected $collection_key = 'exceptionPrincipals';
  protected $denialConditionType = GoogleTypeExpr::class;
  protected $denialConditionDataType = '';
  
  public $deniedPermissions;
  
  public $deniedPrincipals;
  
  public $exceptionPermissions;
  
  public $exceptionPrincipals;

  
  public function setDenialCondition(GoogleTypeExpr $denialCondition)
  {
    $this->denialCondition = $denialCondition;
  }
  
  public function getDenialCondition()
  {
    return $this->denialCondition;
  }
  
  public function setDeniedPermissions($deniedPermissions)
  {
    $this->deniedPermissions = $deniedPermissions;
  }
  
  public function getDeniedPermissions()
  {
    return $this->deniedPermissions;
  }
  
  public function setDeniedPrincipals($deniedPrincipals)
  {
    $this->deniedPrincipals = $deniedPrincipals;
  }
  
  public function getDeniedPrincipals()
  {
    return $this->deniedPrincipals;
  }
  
  public function setExceptionPermissions($exceptionPermissions)
  {
    $this->exceptionPermissions = $exceptionPermissions;
  }
  
  public function getExceptionPermissions()
  {
    return $this->exceptionPermissions;
  }
  
  public function setExceptionPrincipals($exceptionPrincipals)
  {
    $this->exceptionPrincipals = $exceptionPrincipals;
  }
  
  public function getExceptionPrincipals()
  {
    return $this->exceptionPrincipals;
  }
}


class_alias(GoogleIamV2DenyRule::class, 'Google_Service_Iam_GoogleIamV2DenyRule');
