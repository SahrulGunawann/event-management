<?php


namespace Google\Service\Iam;

class PatchServiceAccountRequest extends \Google\Model
{
  protected $serviceAccountType = ServiceAccount::class;
  protected $serviceAccountDataType = '';
  public $serviceAccount;
  
  public $updateMask;

  
  public function setServiceAccount(ServiceAccount $serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(PatchServiceAccountRequest::class, 'Google_Service_Iam_PatchServiceAccountRequest');
