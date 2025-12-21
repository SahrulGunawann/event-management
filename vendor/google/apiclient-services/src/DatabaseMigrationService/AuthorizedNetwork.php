<?php


namespace Google\Service\DatabaseMigrationService;

class AuthorizedNetwork extends \Google\Model
{
  
  public $cidrRange;

  
  public function setCidrRange($cidrRange)
  {
    $this->cidrRange = $cidrRange;
  }
  
  public function getCidrRange()
  {
    return $this->cidrRange;
  }
}


class_alias(AuthorizedNetwork::class, 'Google_Service_DatabaseMigrationService_AuthorizedNetwork');
