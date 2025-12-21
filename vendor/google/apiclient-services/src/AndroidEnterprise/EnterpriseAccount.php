<?php


namespace Google\Service\AndroidEnterprise;

class EnterpriseAccount extends \Google\Model
{
  
  public $accountEmail;

  
  public function setAccountEmail($accountEmail)
  {
    $this->accountEmail = $accountEmail;
  }
  
  public function getAccountEmail()
  {
    return $this->accountEmail;
  }
}


class_alias(EnterpriseAccount::class, 'Google_Service_AndroidEnterprise_EnterpriseAccount');
