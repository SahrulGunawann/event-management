<?php


namespace Google\Service\CertificateManager;

class UsedBy extends \Google\Model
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


class_alias(UsedBy::class, 'Google_Service_CertificateManager_UsedBy');
