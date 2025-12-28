<?php


namespace Google\Service\SecurityCommandCenter;

class IamPolicy extends \Google\Model
{
  
  public $policyBlob;

  
  public function setPolicyBlob($policyBlob)
  {
    $this->policyBlob = $policyBlob;
  }
  
  public function getPolicyBlob()
  {
    return $this->policyBlob;
  }
}


class_alias(IamPolicy::class, 'Google_Service_SecurityCommandCenter_IamPolicy');
