<?php


namespace Google\Service\AndroidManagement;

class CertAuthorityInstalledEvent extends \Google\Model
{
  
  public $certificate;
  
  public $success;
  
  public $userId;

  
  public function setCertificate($certificate)
  {
    $this->certificate = $certificate;
  }
  
  public function getCertificate()
  {
    return $this->certificate;
  }
  
  public function setSuccess($success)
  {
    $this->success = $success;
  }
  
  public function getSuccess()
  {
    return $this->success;
  }
  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(CertAuthorityInstalledEvent::class, 'Google_Service_AndroidManagement_CertAuthorityInstalledEvent');
