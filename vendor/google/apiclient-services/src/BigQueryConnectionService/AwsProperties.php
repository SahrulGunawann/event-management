<?php


namespace Google\Service\BigQueryConnectionService;

class AwsProperties extends \Google\Model
{
  protected $accessRoleType = AwsAccessRole::class;
  protected $accessRoleDataType = '';

  
  public function setAccessRole(AwsAccessRole $accessRole)
  {
    $this->accessRole = $accessRole;
  }
  
  public function getAccessRole()
  {
    return $this->accessRole;
  }
}


class_alias(AwsProperties::class, 'Google_Service_BigQueryConnectionService_AwsProperties');
