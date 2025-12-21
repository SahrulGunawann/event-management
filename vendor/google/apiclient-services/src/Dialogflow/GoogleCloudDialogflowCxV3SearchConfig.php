<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SearchConfig extends \Google\Collection
{
  protected $collection_key = 'filterSpecs';
  protected $boostSpecsType = GoogleCloudDialogflowCxV3BoostSpecs::class;
  protected $boostSpecsDataType = 'array';
  protected $filterSpecsType = GoogleCloudDialogflowCxV3FilterSpecs::class;
  protected $filterSpecsDataType = 'array';

  
  public function setBoostSpecs($boostSpecs)
  {
    $this->boostSpecs = $boostSpecs;
  }
  
  public function getBoostSpecs()
  {
    return $this->boostSpecs;
  }
  
  public function setFilterSpecs($filterSpecs)
  {
    $this->filterSpecs = $filterSpecs;
  }
  
  public function getFilterSpecs()
  {
    return $this->filterSpecs;
  }
}


class_alias(GoogleCloudDialogflowCxV3SearchConfig::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SearchConfig');
