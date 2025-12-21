<?php


namespace Google\Service\Apigee;

class GoogleRpcPreconditionFailure extends \Google\Collection
{
  protected $collection_key = 'violations';
  protected $violationsType = GoogleRpcPreconditionFailureViolation::class;
  protected $violationsDataType = 'array';

  
  public function setViolations($violations)
  {
    $this->violations = $violations;
  }
  
  public function getViolations()
  {
    return $this->violations;
  }
}


class_alias(GoogleRpcPreconditionFailure::class, 'Google_Service_Apigee_GoogleRpcPreconditionFailure');
