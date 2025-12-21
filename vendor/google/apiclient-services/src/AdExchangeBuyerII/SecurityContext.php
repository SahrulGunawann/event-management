<?php


namespace Google\Service\AdExchangeBuyerII;

class SecurityContext extends \Google\Collection
{
  protected $collection_key = 'securities';
  
  public $securities;

  
  public function setSecurities($securities)
  {
    $this->securities = $securities;
  }
  
  public function getSecurities()
  {
    return $this->securities;
  }
}


class_alias(SecurityContext::class, 'Google_Service_AdExchangeBuyerII_SecurityContext');
