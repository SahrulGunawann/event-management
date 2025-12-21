<?php


namespace Google\Service\Iam;

class AuditableService extends \Google\Model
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


class_alias(AuditableService::class, 'Google_Service_Iam_AuditableService');
