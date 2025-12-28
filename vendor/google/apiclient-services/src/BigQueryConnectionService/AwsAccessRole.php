<?php


namespace Google\Service\BigQueryConnectionService;

class AwsAccessRole extends \Google\Model
{
  
  public $iamRoleId;
  
  public $identity;

  
  public function setIamRoleId($iamRoleId)
  {
    $this->iamRoleId = $iamRoleId;
  }
  
  public function getIamRoleId()
  {
    return $this->iamRoleId;
  }
  
  public function setIdentity($identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
}


class_alias(AwsAccessRole::class, 'Google_Service_BigQueryConnectionService_AwsAccessRole');
