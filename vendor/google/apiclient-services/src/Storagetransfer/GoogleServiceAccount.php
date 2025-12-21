<?php


namespace Google\Service\Storagetransfer;

class GoogleServiceAccount extends \Google\Model
{
  
  public $accountEmail;
  
  public $subjectId;

  
  public function setAccountEmail($accountEmail)
  {
    $this->accountEmail = $accountEmail;
  }
  
  public function getAccountEmail()
  {
    return $this->accountEmail;
  }
  
  public function setSubjectId($subjectId)
  {
    $this->subjectId = $subjectId;
  }
  
  public function getSubjectId()
  {
    return $this->subjectId;
  }
}


class_alias(GoogleServiceAccount::class, 'Google_Service_Storagetransfer_GoogleServiceAccount');
