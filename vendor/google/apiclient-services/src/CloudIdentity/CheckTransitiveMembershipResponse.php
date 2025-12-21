<?php


namespace Google\Service\CloudIdentity;

class CheckTransitiveMembershipResponse extends \Google\Model
{
  
  public $hasMembership;

  
  public function setHasMembership($hasMembership)
  {
    $this->hasMembership = $hasMembership;
  }
  
  public function getHasMembership()
  {
    return $this->hasMembership;
  }
}


class_alias(CheckTransitiveMembershipResponse::class, 'Google_Service_CloudIdentity_CheckTransitiveMembershipResponse');
