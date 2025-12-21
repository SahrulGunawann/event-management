<?php


namespace Google\Service\CloudSearch;

class IndexItemOptions extends \Google\Model
{
  
  public $allowUnknownGsuitePrincipals;

  
  public function setAllowUnknownGsuitePrincipals($allowUnknownGsuitePrincipals)
  {
    $this->allowUnknownGsuitePrincipals = $allowUnknownGsuitePrincipals;
  }
  
  public function getAllowUnknownGsuitePrincipals()
  {
    return $this->allowUnknownGsuitePrincipals;
  }
}


class_alias(IndexItemOptions::class, 'Google_Service_CloudSearch_IndexItemOptions');
