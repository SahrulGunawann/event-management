<?php


namespace Google\Service\NetworkSecurity;

class Source extends \Google\Collection
{
  protected $collection_key = 'principals';
  
  public $ipBlocks;
  
  public $principals;

  
  public function setIpBlocks($ipBlocks)
  {
    $this->ipBlocks = $ipBlocks;
  }
  
  public function getIpBlocks()
  {
    return $this->ipBlocks;
  }
  
  public function setPrincipals($principals)
  {
    $this->principals = $principals;
  }
  
  public function getPrincipals()
  {
    return $this->principals;
  }
}


class_alias(Source::class, 'Google_Service_NetworkSecurity_Source');
