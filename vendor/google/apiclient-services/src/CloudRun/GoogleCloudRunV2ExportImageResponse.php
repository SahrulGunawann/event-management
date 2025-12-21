<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ExportImageResponse extends \Google\Model
{
  
  public $operationId;

  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
}


class_alias(GoogleCloudRunV2ExportImageResponse::class, 'Google_Service_CloudRun_GoogleCloudRunV2ExportImageResponse');
