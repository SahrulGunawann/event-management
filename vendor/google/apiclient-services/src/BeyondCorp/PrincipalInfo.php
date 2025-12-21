<?php


namespace Google\Service\BeyondCorp;

class PrincipalInfo extends \Google\Model
{
  protected $serviceAccountType = ServiceAccount::class;
  protected $serviceAccountDataType = '';

  
  public function setServiceAccount(ServiceAccount $serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
}


class_alias(PrincipalInfo::class, 'Google_Service_BeyondCorp_PrincipalInfo');
