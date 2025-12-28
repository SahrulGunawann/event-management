<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3beta1KnowledgeConnectorSettings extends \Google\Collection
{
  protected $collection_key = 'dataStoreConnections';
  protected $dataStoreConnectionsType = GoogleCloudDialogflowCxV3beta1DataStoreConnection::class;
  protected $dataStoreConnectionsDataType = 'array';
  
  public $enabled;
  
  public $targetFlow;
  
  public $targetPage;
  protected $triggerFulfillmentType = GoogleCloudDialogflowCxV3beta1Fulfillment::class;
  protected $triggerFulfillmentDataType = '';

  
  public function setDataStoreConnections($dataStoreConnections)
  {
    $this->dataStoreConnections = $dataStoreConnections;
  }
  
  public function getDataStoreConnections()
  {
    return $this->dataStoreConnections;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setTargetFlow($targetFlow)
  {
    $this->targetFlow = $targetFlow;
  }
  
  public function getTargetFlow()
  {
    return $this->targetFlow;
  }
  
  public function setTargetPage($targetPage)
  {
    $this->targetPage = $targetPage;
  }
  
  public function getTargetPage()
  {
    return $this->targetPage;
  }
  
  public function setTriggerFulfillment(GoogleCloudDialogflowCxV3beta1Fulfillment $triggerFulfillment)
  {
    $this->triggerFulfillment = $triggerFulfillment;
  }
  
  public function getTriggerFulfillment()
  {
    return $this->triggerFulfillment;
  }
}


class_alias(GoogleCloudDialogflowCxV3beta1KnowledgeConnectorSettings::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3beta1KnowledgeConnectorSettings');
