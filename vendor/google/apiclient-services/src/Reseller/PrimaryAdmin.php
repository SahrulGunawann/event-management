<?php


namespace Google\Service\Reseller;

class PrimaryAdmin extends \Google\Model
{
  
  public $primaryEmail;

  
  public function setPrimaryEmail($primaryEmail)
  {
    $this->primaryEmail = $primaryEmail;
  }
  
  public function getPrimaryEmail()
  {
    return $this->primaryEmail;
  }
}


class_alias(PrimaryAdmin::class, 'Google_Service_Reseller_PrimaryAdmin');
