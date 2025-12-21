<?php


namespace Google\Service\Compute;

class CustomErrorResponsePolicy extends \Google\Collection
{
  protected $collection_key = 'errorResponseRules';
  protected $errorResponseRulesType = CustomErrorResponsePolicyCustomErrorResponseRule::class;
  protected $errorResponseRulesDataType = 'array';
  
  public $errorService;

  
  public function setErrorResponseRules($errorResponseRules)
  {
    $this->errorResponseRules = $errorResponseRules;
  }
  
  public function getErrorResponseRules()
  {
    return $this->errorResponseRules;
  }
  
  public function setErrorService($errorService)
  {
    $this->errorService = $errorService;
  }
  
  public function getErrorService()
  {
    return $this->errorService;
  }
}


class_alias(CustomErrorResponsePolicy::class, 'Google_Service_Compute_CustomErrorResponsePolicy');
