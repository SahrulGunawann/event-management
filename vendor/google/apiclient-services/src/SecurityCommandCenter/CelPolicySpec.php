<?php


namespace Google\Service\SecurityCommandCenter;

class CelPolicySpec extends \Google\Model
{
  
  public $spec;

  
  public function setSpec($spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(CelPolicySpec::class, 'Google_Service_SecurityCommandCenter_CelPolicySpec');
