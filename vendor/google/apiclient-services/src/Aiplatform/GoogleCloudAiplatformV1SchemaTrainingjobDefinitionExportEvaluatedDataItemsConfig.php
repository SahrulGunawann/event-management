<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SchemaTrainingjobDefinitionExportEvaluatedDataItemsConfig extends \Google\Model
{
  
  public $destinationBigqueryUri;
  
  public $overrideExistingTable;

  
  public function setDestinationBigqueryUri($destinationBigqueryUri)
  {
    $this->destinationBigqueryUri = $destinationBigqueryUri;
  }
  
  public function getDestinationBigqueryUri()
  {
    return $this->destinationBigqueryUri;
  }
  
  public function setOverrideExistingTable($overrideExistingTable)
  {
    $this->overrideExistingTable = $overrideExistingTable;
  }
  
  public function getOverrideExistingTable()
  {
    return $this->overrideExistingTable;
  }
}


class_alias(GoogleCloudAiplatformV1SchemaTrainingjobDefinitionExportEvaluatedDataItemsConfig::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SchemaTrainingjobDefinitionExportEvaluatedDataItemsConfig');
