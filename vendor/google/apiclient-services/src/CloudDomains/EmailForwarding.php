<?php


namespace Google\Service\CloudDomains;

class EmailForwarding extends \Google\Model
{
  
  public $alias;
  
  public $targetEmailAddress;

  
  public function setAlias($alias)
  {
    $this->alias = $alias;
  }
  
  public function getAlias()
  {
    return $this->alias;
  }
  
  public function setTargetEmailAddress($targetEmailAddress)
  {
    $this->targetEmailAddress = $targetEmailAddress;
  }
  
  public function getTargetEmailAddress()
  {
    return $this->targetEmailAddress;
  }
}


class_alias(EmailForwarding::class, 'Google_Service_CloudDomains_EmailForwarding');
