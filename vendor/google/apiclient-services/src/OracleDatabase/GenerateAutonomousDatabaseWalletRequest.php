<?php


namespace Google\Service\OracleDatabase;

class GenerateAutonomousDatabaseWalletRequest extends \Google\Model
{
  
  public const TYPE_GENERATE_TYPE_UNSPECIFIED = 'GENERATE_TYPE_UNSPECIFIED';
  
  public const TYPE_ALL = 'ALL';
  
  public const TYPE_SINGLE = 'SINGLE';
  
  public $isRegional;
  
  public $password;
  
  public $type;

  
  public function setIsRegional($isRegional)
  {
    $this->isRegional = $isRegional;
  }
  
  public function getIsRegional()
  {
    return $this->isRegional;
  }
  
  public function setPassword($password)
  {
    $this->password = $password;
  }
  
  public function getPassword()
  {
    return $this->password;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GenerateAutonomousDatabaseWalletRequest::class, 'Google_Service_OracleDatabase_GenerateAutonomousDatabaseWalletRequest');
