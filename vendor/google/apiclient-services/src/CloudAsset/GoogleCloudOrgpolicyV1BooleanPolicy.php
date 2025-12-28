<?php


namespace Google\Service\CloudAsset;

class GoogleCloudOrgpolicyV1BooleanPolicy extends \Google\Model
{
  
  public $enforced;

  
  public function setEnforced($enforced)
  {
    $this->enforced = $enforced;
  }
  
  public function getEnforced()
  {
    return $this->enforced;
  }
}


class_alias(GoogleCloudOrgpolicyV1BooleanPolicy::class, 'Google_Service_CloudAsset_GoogleCloudOrgpolicyV1BooleanPolicy');
