<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1ExportOperationMetadata extends \Google\Model
{
  protected $exportedGcsDestinationType = GoogleCloudDialogflowV2beta1GcsDestination::class;
  protected $exportedGcsDestinationDataType = '';

  
  public function setExportedGcsDestination(GoogleCloudDialogflowV2beta1GcsDestination $exportedGcsDestination)
  {
    $this->exportedGcsDestination = $exportedGcsDestination;
  }
  
  public function getExportedGcsDestination()
  {
    return $this->exportedGcsDestination;
  }
}


class_alias(GoogleCloudDialogflowV2beta1ExportOperationMetadata::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1ExportOperationMetadata');
