<?php


namespace Google\Service\Eventarc;

class OrganizationSubscription extends \Google\Model
{
  
  public $enabled;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
}


class_alias(OrganizationSubscription::class, 'Google_Service_Eventarc_OrganizationSubscription');
