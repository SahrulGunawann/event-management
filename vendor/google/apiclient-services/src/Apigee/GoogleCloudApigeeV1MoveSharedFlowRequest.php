<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1MoveSharedFlowRequest extends \Google\Model
{
  
  public $space;

  
  public function setSpace($space)
  {
    $this->space = $space;
  }
  
  public function getSpace()
  {
    return $this->space;
  }
}


class_alias(GoogleCloudApigeeV1MoveSharedFlowRequest::class, 'Google_Service_Apigee_GoogleCloudApigeeV1MoveSharedFlowRequest');
