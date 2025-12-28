<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3BoostSpecs extends \Google\Collection
{
  protected $collection_key = 'spec';
  
  public $dataStores;
  protected $specType = GoogleCloudDialogflowCxV3BoostSpec::class;
  protected $specDataType = 'array';

  
  public function setDataStores($dataStores)
  {
    $this->dataStores = $dataStores;
  }
  
  public function getDataStores()
  {
    return $this->dataStores;
  }
  
  public function setSpec($spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
}


class_alias(GoogleCloudDialogflowCxV3BoostSpecs::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3BoostSpecs');
