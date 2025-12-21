<?php


namespace Google\Service\Licensing;

class LicenseAssignmentInsert extends \Google\Model
{
  
  public $userId;

  
  public function setUserId($userId)
  {
    $this->userId = $userId;
  }
  
  public function getUserId()
  {
    return $this->userId;
  }
}


class_alias(LicenseAssignmentInsert::class, 'Google_Service_Licensing_LicenseAssignmentInsert');
