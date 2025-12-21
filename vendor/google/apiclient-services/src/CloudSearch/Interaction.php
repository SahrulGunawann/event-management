<?php


namespace Google\Service\CloudSearch;

class Interaction extends \Google\Model
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_VIEW = 'VIEW';
  
  public const TYPE_EDIT = 'EDIT';
  
  public $interactionTime;
  protected $principalType = Principal::class;
  protected $principalDataType = '';
  
  public $type;

  
  public function setInteractionTime($interactionTime)
  {
    $this->interactionTime = $interactionTime;
  }
  
  public function getInteractionTime()
  {
    return $this->interactionTime;
  }
  
  public function setPrincipal(Principal $principal)
  {
    $this->principal = $principal;
  }
  
  public function getPrincipal()
  {
    return $this->principal;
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


class_alias(Interaction::class, 'Google_Service_CloudSearch_Interaction');
