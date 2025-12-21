<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1DeleteDocumentAction extends \Google\Model
{
  
  public $enableHardDelete;

  
  public function setEnableHardDelete($enableHardDelete)
  {
    $this->enableHardDelete = $enableHardDelete;
  }
  
  public function getEnableHardDelete()
  {
    return $this->enableHardDelete;
  }
}


class_alias(GoogleCloudContentwarehouseV1DeleteDocumentAction::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1DeleteDocumentAction');
