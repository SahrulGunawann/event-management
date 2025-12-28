<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2ExportOperationMetadata extends \Google\Model
{
  protected $exportedGcsDestinationType = GoogleCloudDialogflowV2GcsDestination::class;
  protected $exportedGcsDestinationDataType = '';

  
  public function setExportedGcsDestination(GoogleCloudDialogflowV2GcsDestination $exportedGcsDestination)
  {
    $this->exportedGcsDestination = $exportedGcsDestination;
  }
  
  public function getExportedGcsDestination()
  {
    return $this->exportedGcsDestination;
  }
}


class_alias(GoogleCloudDialogflowV2ExportOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2ExportOperationMetadata');
