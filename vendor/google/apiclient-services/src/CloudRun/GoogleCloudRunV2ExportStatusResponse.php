<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ExportStatusResponse extends \Google\Collection
{
  
  public const OPERATION_STATE_OPERATION_STATE_UNSPECIFIED = 'OPERATION_STATE_UNSPECIFIED';
  
  public const OPERATION_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const OPERATION_STATE_FINISHED = 'FINISHED';
  protected $collection_key = 'imageExportStatuses';
  protected $imageExportStatusesType = GoogleCloudRunV2ImageExportStatus::class;
  protected $imageExportStatusesDataType = 'array';
  
  public $operationId;
  
  public $operationState;

  
  public function setImageExportStatuses($imageExportStatuses)
  {
    $this->imageExportStatuses = $imageExportStatuses;
  }
  
  public function getImageExportStatuses()
  {
    return $this->imageExportStatuses;
  }
  
  public function setOperationId($operationId)
  {
    $this->operationId = $operationId;
  }
  
  public function getOperationId()
  {
    return $this->operationId;
  }
  
  public function setOperationState($operationState)
  {
    $this->operationState = $operationState;
  }
  
  public function getOperationState()
  {
    return $this->operationState;
  }
}


class_alias(GoogleCloudRunV2ExportStatusResponse::class, 'Google_Service_CloudRun_GoogleCloudRunV2ExportStatusResponse');
