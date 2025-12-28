<?php


namespace Google\Service\CloudSearch;

class CheckAccessResponse extends \Google\Model
{
  
  public $hasAccess;

  
  public function setHasAccess($hasAccess)
  {
    $this->hasAccess = $hasAccess;
  }
  
  public function getHasAccess()
  {
    return $this->hasAccess;
  }
}


class_alias(CheckAccessResponse::class, 'Google_Service_CloudSearch_CheckAccessResponse');
