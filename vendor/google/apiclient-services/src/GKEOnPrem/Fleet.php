<?php


namespace Google\Service\GKEOnPrem;

class Fleet extends \Google\Model
{
  
  public $membership;

  
  public function setMembership($membership)
  {
    $this->membership = $membership;
  }
  
  public function getMembership()
  {
    return $this->membership;
  }
}


class_alias(Fleet::class, 'Google_Service_GKEOnPrem_Fleet');
