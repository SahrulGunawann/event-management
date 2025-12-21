<?php


namespace Google\Service\AndroidManagement;

class ApiLevelCondition extends \Google\Model
{
  
  public $minApiLevel;

  
  public function setMinApiLevel($minApiLevel)
  {
    $this->minApiLevel = $minApiLevel;
  }
  
  public function getMinApiLevel()
  {
    return $this->minApiLevel;
  }
}


class_alias(ApiLevelCondition::class, 'Google_Service_AndroidManagement_ApiLevelCondition');
