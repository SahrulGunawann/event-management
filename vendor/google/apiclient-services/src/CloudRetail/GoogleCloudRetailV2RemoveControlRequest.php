<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2RemoveControlRequest extends \Google\Model
{
  
  public $controlId;

  
  public function setControlId($controlId)
  {
    $this->controlId = $controlId;
  }
  
  public function getControlId()
  {
    return $this->controlId;
  }
}


class_alias(GoogleCloudRetailV2RemoveControlRequest::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2RemoveControlRequest');
