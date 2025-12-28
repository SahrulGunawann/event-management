<?php


namespace Google\Service\Iam;

class Aws extends \Google\Model
{
  
  public $accountId;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
}


class_alias(Aws::class, 'Google_Service_Iam_Aws');
