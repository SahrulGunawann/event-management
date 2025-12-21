<?php


namespace Google\Service\TagManager;

class RevertVariableResponse extends \Google\Model
{
  protected $variableType = Variable::class;
  protected $variableDataType = '';

  
  public function setVariable(Variable $variable)
  {
    $this->variable = $variable;
  }
  
  public function getVariable()
  {
    return $this->variable;
  }
}


class_alias(RevertVariableResponse::class, 'Google_Service_TagManager_RevertVariableResponse');
