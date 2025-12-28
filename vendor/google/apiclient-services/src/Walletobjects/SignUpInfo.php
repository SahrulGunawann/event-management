<?php


namespace Google\Service\Walletobjects;

class SignUpInfo extends \Google\Model
{
  
  public $classId;

  
  public function setClassId($classId)
  {
    $this->classId = $classId;
  }
  
  public function getClassId()
  {
    return $this->classId;
  }
}


class_alias(SignUpInfo::class, 'Google_Service_Walletobjects_SignUpInfo');
