<?php


namespace Google\Service\CloudDebugger;

class AliasContext extends \Google\Model
{
  
  public $kind;
  
  public $name;

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AliasContext::class, 'Google_Service_CloudDebugger_AliasContext');
