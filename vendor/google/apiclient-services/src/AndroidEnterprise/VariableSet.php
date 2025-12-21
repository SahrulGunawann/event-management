<?php


namespace Google\Service\AndroidEnterprise;

class VariableSet extends \Google\Model
{
  
  public $placeholder;
  
  public $userValue;

  
  public function setPlaceholder($placeholder)
  {
    $this->placeholder = $placeholder;
  }
  
  public function getPlaceholder()
  {
    return $this->placeholder;
  }
  
  public function setUserValue($userValue)
  {
    $this->userValue = $userValue;
  }
  
  public function getUserValue()
  {
    return $this->userValue;
  }
}


class_alias(VariableSet::class, 'Google_Service_AndroidEnterprise_VariableSet');
