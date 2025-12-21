<?php


namespace Google\Service\Datastore;

class KindExpression extends \Google\Model
{
  
  public $name;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(KindExpression::class, 'Google_Service_Datastore_KindExpression');
