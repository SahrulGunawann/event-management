<?php


namespace Google\Service\PeopleService;

class DomainMembership extends \Google\Model
{
  
  public $inViewerDomain;

  
  public function setInViewerDomain($inViewerDomain)
  {
    $this->inViewerDomain = $inViewerDomain;
  }
  
  public function getInViewerDomain()
  {
    return $this->inViewerDomain;
  }
}


class_alias(DomainMembership::class, 'Google_Service_PeopleService_DomainMembership');
