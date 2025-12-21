<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2InputDataset extends \Google\Model
{
  
  public $dataset;

  
  public function setDataset($dataset)
  {
    $this->dataset = $dataset;
  }
  
  public function getDataset()
  {
    return $this->dataset;
  }
}


class_alias(GoogleCloudDialogflowV2InputDataset::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2InputDataset');
