<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RulePinAction extends \Google\Model
{
  
  public $pinMap;

  
  public function setPinMap($pinMap)
  {
    $this->pinMap = $pinMap;
  }
  
  public function getPinMap()
  {
    return $this->pinMap;
  }
}


class_alias(GoogleCloudRetailV2RulePinAction::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RulePinAction');
