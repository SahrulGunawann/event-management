<?php


namespace Google\Service\CloudAsset;

class IdentitySelector extends \Google\Model
{
  
  public $identity;

  
  public function setIdentity($identity)
  {
    $this->identity = $identity;
  }
  
  public function getIdentity()
  {
    return $this->identity;
  }
}


class_alias(IdentitySelector::class, 'Google_Service_CloudAsset_IdentitySelector');
